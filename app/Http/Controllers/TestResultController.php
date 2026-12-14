<?php

namespace App\Http\Controllers;

use App\Models\PatientVisit;
use App\Models\PatientVisitTest;
use App\Models\SubTestParameter;
use App\Models\TestResult;
use App\Models\EmailLog;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class TestResultController extends Controller
{
    // Display all registered laboratory tests.
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        // Allow only supported pagination sizes.
        $allowedPerPage = [10, 25, 50, 100];

        $perPage = (int) $request->input('per_page', 10);

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $visitTests = PatientVisitTest::with([
            'patientVisit.patient',
            'patientVisit.doctor',
            'patientVisit.visitTests.test',
            'patientVisit.visitTests.results',
            'test',
            'results',
        ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('patientVisit', function ($visitQuery) use ($search) {
                        $visitQuery->where('visit_code', 'like', "%{$search}%")
                            ->orWhereHas('patient', function ($patientQuery) use ($search) {
                                $patientQuery
                                    ->where('name', 'like', "%{$search}%")
                                    ->orWhere('patient_code', 'like', "%{$search}%");
                            });
                    })
                    ->orWhereHas('test', function ($testQuery) use ($search) {
                        $testQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('test_code', 'like', "%{$search}%");
                    });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('results.index', compact(
            'visitTests',
            'search',
            'status',
            'perPage'
        ));
    }


    // Show result entry form with predefined test parameters.
    public function create($visitTestId)
    {
        $visitTest = PatientVisitTest::with([
            'patientVisit.patient',
            'patientVisit.doctor',
            'test.parameters',
            'test.subTests.parameters',
            'results',
        ])->findOrFail($visitTestId);

        return view('results.create', compact('visitTest'));
    }


    // Reference range for one parameter, by patient gender.
    private function referenceRange($parameter, string $gender): string
    {
        if (in_array($gender, ['female', 'f'])) {

            return $parameter->nr_female;

        } elseif (in_array($gender, ['male', 'm'])) {

            return $parameter->nr_male;

        }

        return 'Male: '
            . ($parameter->nr_male ?: 'N/A')
            . ' | Female: '
            . ($parameter->nr_female ?: 'N/A');
    }


    // Save a result using parameters configured in Test Management.
    public function store(Request $request, $visitTestId)
    {
        $validated = $request->validate([
            'test_parameter_id' => ['nullable', 'integer'],
            'sub_test_parameter_id' => ['nullable', 'integer'],
            'result_value' => ['required', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $visitTestId) {

            $visitTest = PatientVisitTest::with([
                'patientVisit.patient',
                'test.parameters',
                'test.subTests.parameters',
            ])
                ->lockForUpdate()
                ->findOrFail($visitTestId);

            if (!$visitTest->test) {
                throw ValidationException::withMessages([
                    'result_value' => 'This test is unavailable.',
                ]);
            }

            // A sub-test parameter is saved the same way as a main
            // parameter, but the result is marked with the sub-test
            // name so reports can group it under that sub-test.
            $subTestName = null;

            if (!empty($validated['sub_test_parameter_id'])) {

                // Confirm that the sub-test parameter belongs
                // to a sub-test of this test.
                $subParameter = SubTestParameter::with('subTest')
                    ->findOrFail($validated['sub_test_parameter_id']);

                if (
                    !$subParameter->subTest
                    || $subParameter->subTest->test_id !== $visitTest->test_id
                ) {
                    throw ValidationException::withMessages([
                        'result_value' => 'This parameter does not belong to this test.',
                    ]);
                }

                $parameter = $subParameter;
                $subTestName = $subParameter->subTest->name;

            } else {

                if (empty($validated['test_parameter_id'])) {
                    throw ValidationException::withMessages([
                        'result_value' => 'Select a parameter first.',
                    ]);
                }

                // Confirm that the selected parameter belongs to this test.
                $parameter = $visitTest->test->parameters()
                    ->where('id', $validated['test_parameter_id'])
                    ->firstOrFail();
            }

            // Get patient information.
            $patient = $visitTest->patientVisit->patient;

            // Determine patient's gender.
            $gender = strtolower(trim(
                $patient->gender ?? $patient->sex ?? ''
            ));

            $referenceRange = $this->referenceRange($parameter, $gender);

            // Prevent duplicate result entries for the same parameter.
            // A main parameter and a sub-test parameter may share a
            // name, so the sub-test name is part of the match.
            $existingResult = $visitTest->results()
                ->where('parameter_name', $parameter->parameter)
                ->when(
                    $subTestName === null,
                    fn ($query) => $query->whereNull('sub_test_name'),
                    fn ($query) => $query->where('sub_test_name', $subTestName)
                )
                ->first();

            if ($existingResult) {
                throw ValidationException::withMessages([
                    'result_value' => 'A result for this parameter has already been added.',
                ]);
            }

            // Automatically get parameter details from Test Management.
            $data = [
                'parameter_name' => $parameter->parameter,
                'sub_test_name' => $subTestName,
                'result_value' => $validated['result_value'],
                'unit' => $parameter->unit,
                'reference_range' => $referenceRange,
                'remarks' => $validated['remarks'] ?? null,
                'result_status' => 'pending',
            ];

            // Save result.
            $result = $visitTest->results()->create($data);

            // Update test status.
            $visitTest->update([
                'status' => 'processing',
            ]);

            // Update patient visit status.
            $visitTest->patientVisit->update([
                'visit_status' => 'processing',
            ]);

            // Activity log.
            ActivityLogger::log(
                action: 'created',
                module: 'Test Results',
                description: 'New test result parameter added: '
                    . $result->parameter_name
                    . ' for patient: '
                    . $patient->name,
                newValues: [
                    'result_id' => $result->id,
                    'visit_test_id' => $visitTest->id,
                    'visit_id' => $visitTest->patient_visit_id,
                    'visit_code' => $visitTest->patientVisit->visit_code,
                    'patient_id' => $visitTest->patientVisit->patient_id,
                    'patient_name' => $patient->name,
                    'test_name' => $visitTest->test->name ?? 'Test unavailable',
                    'parameter_name' => $result->parameter_name,
                    'result_value' => $result->result_value,
                    'unit' => $result->unit,
                    'reference_range' => $result->reference_range,
                    'result_status' => $result->result_status,
                ]
            );
        });

        return redirect()
            ->route('results.create', $visitTestId)
            ->with('success', 'Test result saved successfully.');
    }


    // Save results for all pending parameters of a test at once.
    // Save All completes the work: saved results are finalised
    // immediately, there is no separate verify step.
    public function storeAll(Request $request, $visitTestId)
    {
        $validated = $request->validate([
            'results' => ['nullable', 'array'],
            'results.*.result_value' => ['nullable', 'string', 'max:255'],
            'results.*.remarks' => ['nullable', 'string', 'max:2000'],
            'sub_results' => ['nullable', 'array'],
            'sub_results.*.result_value' => ['nullable', 'string', 'max:255'],
            'sub_results.*.remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $outcome = DB::transaction(function () use ($validated, $visitTestId) {

            $visitTest = PatientVisitTest::with([
                'patientVisit.patient',
                'test.parameters',
                'test.subTests.parameters',
            ])
                ->lockForUpdate()
                ->findOrFail($visitTestId);

            $patient = $visitTest->patientVisit->patient;

            $gender = strtolower(trim(
                $patient->gender ?? $patient->sex ?? ''
            ));

            $saved = 0;

            foreach ($validated['results'] ?? [] as $parameterId => $input) {

                $resultValue = trim($input['result_value'] ?? '');

                if ($resultValue === '') {
                    continue;
                }

                // Confirm that the parameter belongs to this test.
                $parameter = $visitTest->test
                    ? $visitTest->test->parameters()
                        ->where('id', $parameterId)
                        ->first()
                    : null;

                if (!$parameter) {
                    continue;
                }

                // Skip parameters that already have a result.
                // Main parameters have no sub-test name.
                $existingResult = $visitTest->results()
                    ->where('parameter_name', $parameter->parameter)
                    ->whereNull('sub_test_name')
                    ->first();

                if ($existingResult) {
                    continue;
                }

                if (in_array($gender, ['female', 'f'])) {

                    $referenceRange = $parameter->nr_female;

                } elseif (in_array($gender, ['male', 'm'])) {

                    $referenceRange = $parameter->nr_male;

                } else {

                    $referenceRange = 'Male: '
                        . ($parameter->nr_male ?: 'N/A')
                        . ' | Female: '
                        . ($parameter->nr_female ?: 'N/A');
                }

                $data = [
                    'parameter_name' => $parameter->parameter,
                    'sub_test_name' => null,
                    'result_value' => $resultValue,
                    'unit' => $parameter->unit,
                    'reference_range' => $referenceRange,
                    'remarks' => $input['remarks'] ?? null,
                    'result_status' => 'pending',
                ];

                $result = $visitTest->results()->create($data);

                // Activity log.
                ActivityLogger::log(
                    action: 'created',
                    module: 'Test Results',
                    description: 'New test result parameter added: '
                        . $result->parameter_name
                        . ' for patient: '
                        . $patient->name,
                    newValues: [
                        'result_id' => $result->id,
                        'visit_test_id' => $visitTest->id,
                        'visit_id' => $visitTest->patient_visit_id,
                        'visit_code' => $visitTest->patientVisit->visit_code,
                        'patient_id' => $visitTest->patientVisit->patient_id,
                        'patient_name' => $patient->name,
                        'test_name' => $visitTest->test->name ?? 'Test unavailable',
                        'parameter_name' => $result->parameter_name,
                        'result_value' => $result->result_value,
                        'unit' => $result->unit,
                        'reference_range' => $result->reference_range,
                        'result_status' => $result->result_status,
                    ]
                );

                $saved++;
            }

            // Save sub-test results the same way as main results,
            // marked with the sub-test name for report grouping.
            foreach ($validated['sub_results'] ?? [] as $subParameterId => $input) {

                $resultValue = trim($input['result_value'] ?? '');

                if ($resultValue === '') {
                    continue;
                }

                // Confirm that the sub-test parameter belongs
                // to a sub-test of this test.
                $subParameter = SubTestParameter::with('subTest')
                    ->find($subParameterId);

                if (
                    !$subParameter
                    || !$subParameter->subTest
                    || $subParameter->subTest->test_id !== $visitTest->test_id
                ) {
                    continue;
                }

                $subTestName = $subParameter->subTest->name;

                // Skip sub-test parameters that already have a result.
                $existingResult = $visitTest->results()
                    ->where('parameter_name', $subParameter->parameter)
                    ->where('sub_test_name', $subTestName)
                    ->first();

                if ($existingResult) {
                    continue;
                }

                $referenceRange = $this->referenceRange(
                    $subParameter,
                    $gender
                );

                $data = [
                    'parameter_name' => $subParameter->parameter,
                    'sub_test_name' => $subTestName,
                    'result_value' => $resultValue,
                    'unit' => $subParameter->unit,
                    'reference_range' => $referenceRange,
                    'remarks' => $input['remarks'] ?? null,
                    'result_status' => 'pending',
                ];

                $result = $visitTest->results()->create($data);

                // Activity log.
                ActivityLogger::log(
                    action: 'created',
                    module: 'Test Results',
                    description: 'New test result parameter added: '
                        . $result->parameter_name
                        . ' (' . $subTestName . ')'
                        . ' for patient: '
                        . $patient->name,
                    newValues: [
                        'result_id' => $result->id,
                        'visit_test_id' => $visitTest->id,
                        'visit_id' => $visitTest->patient_visit_id,
                        'visit_code' => $visitTest->patientVisit->visit_code,
                        'patient_id' => $visitTest->patientVisit->patient_id,
                        'patient_name' => $patient->name,
                        'test_name' => $visitTest->test->name ?? 'Test unavailable',
                        'sub_test_name' => $subTestName,
                        'parameter_name' => $result->parameter_name,
                        'result_value' => $result->result_value,
                        'unit' => $result->unit,
                        'reference_range' => $result->reference_range,
                        'result_status' => $result->result_status,
                    ]
                );

                $saved++;
            }

            // Save All completes the work: every saved result with a
            // value is finalised immediately, including results saved
            // earlier that were still pending. No verify step remains.
            $finalised = 0;

            $unfinalisedResults = $visitTest->results()
                ->whereNull('verified_at')
                ->whereNotNull('result_value')
                ->where('result_value', '!=', '')
                ->lockForUpdate()
                ->get();

            foreach ($unfinalisedResults as $result) {

                $result->update([
                    'result_status' => 'verified',
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                ]);

                // Activity log.
                ActivityLogger::log(
                    action: 'completed',
                    module: 'Test Results',
                    description: 'Test result completed: '
                        . $result->parameter_name
                        . ' for patient: '
                        . $patient->name,
                    oldValues: [
                        'result_status' => 'pending',
                        'verified_by' => null,
                        'verified_at' => null,
                    ],
                    newValues: [
                        'result_id' => $result->id,
                        'visit_test_id' => $visitTest->id,
                        'visit_id' => $visitTest->patient_visit_id,
                        'visit_code' => $visitTest->patientVisit->visit_code,
                        'patient_id' => $visitTest->patientVisit->patient_id,
                        'patient_name' => $patient->name,
                        'test_name' => $visitTest->test->name ?? 'Test unavailable',
                        'parameter_name' => $result->parameter_name,
                        'result_value' => $result->result_value,
                        'unit' => $result->unit,
                        'reference_range' => $result->reference_range,
                        'verified_by' => auth()->id(),
                        'verified_at' => $result->verified_at,
                        'result_status' => 'verified',
                    ]
                );

                $finalised++;
            }

            // The test is completed once every main parameter and
            // every sub-test parameter has a finalised result;
            // otherwise it stays processing.
            if (!$visitTest->test) {

                $allParametersDone = $visitTest->results()
                    ->whereNull('verified_at')
                    ->doesntExist();

            } else {

                $allMainDone = $visitTest->test->parameters->every(
                    function ($parameter) use ($visitTest) {
                        return $visitTest->results()
                            ->where('parameter_name', $parameter->parameter)
                            ->whereNull('sub_test_name')
                            ->whereNotNull('verified_at')
                            ->exists();
                    }
                );

                $allSubDone = $visitTest->test->subTests->every(
                    function ($subTest) use ($visitTest) {
                        return $subTest->parameters->every(
                            function ($parameter) use ($visitTest, $subTest) {
                                return $visitTest->results()
                                    ->where('parameter_name', $parameter->parameter)
                                    ->where('sub_test_name', $subTest->name)
                                    ->whereNotNull('verified_at')
                                    ->exists();
                            }
                        );
                    }
                );

                $allParametersDone = $allMainDone && $allSubDone;
            }

            $testCompleted = false;
            $completedVisitId = null;

            if ($saved > 0 || $finalised > 0) {

                // Update test status.
                $visitTest->update([
                    'status' => $allParametersDone ? 'completed' : 'processing',
                ]);

                $testCompleted = $allParametersDone;

                // Check whether all tests of this visit are completed.
                $allTestsCompleted = $visitTest->patientVisit->visitTests()
                    ->where('status', '!=', 'completed')
                    ->doesntExist();

                if ($allTestsCompleted) {

                    $visitTest->patientVisit->update([
                        'visit_status' => 'completed',
                    ]);

                    $completedVisitId = $visitTest->patient_visit_id;

                } else {

                    $visitTest->patientVisit->update([
                        'visit_status' => 'processing',
                    ]);
                }
            }

            return [
                'saved' => $saved,
                'finalised' => $finalised,
                'test_completed' => $testCompleted,
                'visit_id' => $completedVisitId,
            ];
        });

        if ($outcome['saved'] === 0 && $outcome['finalised'] === 0) {
            return back()->withErrors([
                'result_value' => 'Enter at least one result value before saving.',
            ]);
        }

        // Send email when all tests of the visit are completed.
        if (!empty($outcome['visit_id'])) {
            $this->sendReportReadyNotification(
                $outcome['visit_id']
            );
        }

        return redirect()
            ->route('results.create', $visitTestId)
            ->with('success', $outcome['test_completed']
                ? 'All results saved successfully. This test is now completed.'
                : 'All results saved successfully.');
    }


    // Show existing result for editing.
    public function edit($id)
    {
        $result = TestResult::with([
            'patientVisitTest.patientVisit.patient',
            'patientVisitTest.test',
        ])->findOrFail($id);

        return view('results.edit', compact('result'));
    }


    // Update an existing result.
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'parameter_name' => ['required', 'string', 'max:255'],
            'result_value' => ['nullable', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:100'],
            'reference_range' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $result = DB::transaction(function () use ($data, $id) {

            $result = TestResult::with([
                'patientVisitTest.patientVisit.patient',
                'patientVisitTest.test',
            ])
                ->lockForUpdate()
                ->findOrFail($id);

            if ($result->verified_at !== null) {
                return null;
            }

            $oldValues = [
                'parameter_name' => $result->parameter_name,
                'result_value' => $result->result_value,
                'unit' => $result->unit,
                'reference_range' => $result->reference_range,
                'remarks' => $result->remarks,
                'result_status' => $result->result_status,
            ];

            $result->update($data);

            $newValues = [
                'parameter_name' => $result->parameter_name,
                'result_value' => $result->result_value,
                'unit' => $result->unit,
                'reference_range' => $result->reference_range,
                'remarks' => $result->remarks,
                'result_status' => $result->result_status,
            ];

            ActivityLogger::log(
                action: 'updated',
                module: 'Test Results',
                description: 'Test result updated: '
                    . $result->parameter_name
                    . ' for patient: '
                    . $result->patientVisitTest->patientVisit->patient->name,
                oldValues: $oldValues,
                newValues: array_merge($newValues, [
                    'result_id' => $result->id,
                    'visit_id' => $result->patientVisitTest->patient_visit_id,
                    'test_name' => $result->patientVisitTest->test->name ?? 'Test unavailable',
                ])
            );

            return $result;
        });

        if (!$result) {
            return back()->withErrors([
                'result' => 'Completed results cannot be edited directly. A revision workflow is required.',
            ]);
        }

        return redirect()
            ->route('results.create', $result->patient_visit_test_id)
            ->with('success', 'Test result updated successfully.');
    }


    // Delete a registered test and its associated result parameters.
    public function destroy($visitTestId)
    {
        DB::transaction(function () use ($visitTestId) {

            $visitTest = PatientVisitTest::with([
                'patientVisit.patient',
                'test',
                'results',
            ])
                ->lockForUpdate()
                ->findOrFail($visitTestId);

            $visit = $visitTest->patientVisit;

            $oldValues = [
                'visit_test_id' => $visitTest->id,
                'visit_id' => $visitTest->patient_visit_id,
                'visit_code' => $visit->visit_code,
                'patient_id' => $visit->patient_id,
                'patient_name' => $visit->patient->name ?? 'N/A',
                'test_id' => $visitTest->test_id,
                'test_name' => $visitTest->test->name ?? 'N/A',
                'status' => $visitTest->status,
                'test_price' => $visitTest->test_price,
                'discount' => $visitTest->discount,
                'final_price' => $visitTest->final_price,
                'deleted_result_count' => $visitTest->results->count(),
            ];

            ActivityLogger::log(
                action: 'deleted',
                module: 'Test Results',
                description: 'Registered test deleted: '
                    . ($visitTest->test->name ?? 'N/A')
                    . ' for patient: '
                    . ($visit->patient->name ?? 'N/A'),
                oldValues: $oldValues
            );

            // Delete associated results.
            $visitTest->results()->delete();

            // Delete registered test.
            $visitTest->delete();

            $remainingTests = $visit->visitTests();

            if (!$remainingTests->exists()) {

                $visit->update([
                    'visit_status' => 'pending',
                ]);

            } else {

                $allTestsCompleted = (clone $remainingTests)
                    ->where('status', '!=', 'completed')
                    ->doesntExist();

                if ($allTestsCompleted) {

                    $visit->update([
                        'visit_status' => 'completed',
                    ]);

                } else {

                    $hasResults = TestResult::whereHas(
                        'patientVisitTest',
                        function ($query) use ($visit) {
                            $query->where('patient_visit_id', $visit->id);
                        }
                    )->exists();

                    $visit->update([
                        'visit_status' => $hasResults ? 'processing' : 'pending',
                    ]);
                }
            }
        });

        return redirect()
            ->route('results.index')
            ->with('success', 'Registered test and its associated results deleted successfully.');
    }


    // Send report-ready email and record its status.
    // A notification failure must never break saving results,
    // so any unexpected error here is only logged.
    private function sendReportReadyNotification($visitId)
    {
        try {

            $visit = PatientVisit::with('patient')->find($visitId);

            if (!$visit || !$visit->patient) {
                return;
            }

            $patientEmail = $visit->patient->email;

            if (
                empty($patientEmail)
                || !filter_var($patientEmail, FILTER_VALIDATE_EMAIL)
            ) {
                // No valid email address to send to. The
                // email_logs.patient_email column cannot be null,
                // so no "skipped" row is written — just skip.
                return;
            }

            $alreadySent = EmailLog::where('patient_visit_id', $visit->id)
                ->where('status', 'sent')
                ->exists();

            if ($alreadySent) {
                return;
            }

            $emailLog = EmailLog::create([
                'patient_visit_id' => $visit->id,
                'patient_email' => $patientEmail,
                'subject' => 'Your laboratory report is ready',
                'status' => 'pending',
            ]);

            try {

                $patientName = $visit->patient->name;
                $visitCode = $visit->visit_code;

                $message = "Dear {$patientName},\n\n"
                    . "Your laboratory report is ready.\n\n"
                    . "Visit ID: {$visitCode}\n\n"
                    . "Please contact the laboratory to receive your report.\n\n"
                    . "Thank you,\n"
                    . "MedLab Diagnostic Center";

                Mail::raw($message, function ($mail) use ($patientEmail) {
                    $mail->to($patientEmail)
                        ->subject('Your laboratory report is ready');
                });

                $emailLog->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                    'error_message' => null,
                ]);

            } catch (Throwable $exception) {

                $emailLog->update([
                    'status' => 'failed',
                    'error_message' => $exception->getMessage(),
                ]);

                Log::error('MedLab report-ready email failed.', [
                    'visit_id' => $visit->id,
                    'email' => $patientEmail,
                    'error' => $exception->getMessage(),
                ]);
            }

        } catch (Throwable $exception) {

            Log::error('MedLab report-ready notification failed.', [
                'visit_id' => $visitId,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
