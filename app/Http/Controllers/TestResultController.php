<?php

namespace App\Http\Controllers;

use App\Models\PatientVisit;
use App\Models\PatientVisitTest;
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
            'results',
        ])->findOrFail($visitTestId);

        return view('results.create', compact('visitTest'));
    }


    // Save a result using parameters configured in Test Management.
    public function store(Request $request, $visitTestId)
    {
        $validated = $request->validate([
            'test_parameter_id' => ['required', 'integer'],
            'result_value' => ['required', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $visitTestId) {

            $visitTest = PatientVisitTest::with([
                'patientVisit.patient',
                'test.parameters',
            ])
                ->lockForUpdate()
                ->findOrFail($visitTestId);

            // Confirm that the selected parameter belongs to this test.
            $parameter = $visitTest->test->parameters()
                ->where('id', $validated['test_parameter_id'])
                ->firstOrFail();

            // Get patient information.
            $patient = $visitTest->patientVisit->patient;

            // Determine patient's gender.
            $gender = strtolower(trim(
                $patient->gender ?? $patient->sex ?? ''
            ));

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

            // Prevent duplicate result entries for the same parameter.
            $existingResult = $visitTest->results()
                ->where('parameter_name', $parameter->parameter)
                ->first();

            if ($existingResult) {
                throw ValidationException::withMessages([
                    'result_value' => 'A result for this parameter has already been added.',
                ]);
            }

            // Automatically get parameter details from Test Management.
            $data = [
                'parameter_name' => $parameter->parameter,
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
                    'test_name' => $visitTest->test->name,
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
    public function storeAll(Request $request, $visitTestId)
    {
        $validated = $request->validate([
            'results' => ['nullable', 'array'],
            'results.*.result_value' => ['nullable', 'string', 'max:255'],
            'results.*.remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $savedCount = DB::transaction(function () use ($validated, $visitTestId) {

            $visitTest = PatientVisitTest::with([
                'patientVisit.patient',
                'test.parameters',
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
                $parameter = $visitTest->test->parameters()
                    ->where('id', $parameterId)
                    ->first();

                if (!$parameter) {
                    continue;
                }

                // Skip parameters that already have a result.
                $existingResult = $visitTest->results()
                    ->where('parameter_name', $parameter->parameter)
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
                        'test_name' => $visitTest->test->name,
                        'parameter_name' => $result->parameter_name,
                        'result_value' => $result->result_value,
                        'unit' => $result->unit,
                        'reference_range' => $result->reference_range,
                        'result_status' => $result->result_status,
                    ]
                );

                $saved++;
            }

            if ($saved > 0) {

                // Update test status.
                $visitTest->update([
                    'status' => 'processing',
                ]);

                // Update patient visit status.
                $visitTest->patientVisit->update([
                    'visit_status' => 'processing',
                ]);
            }

            return $saved;
        });

        if ($savedCount === 0) {
            return back()->withErrors([
                'result_value' => 'Enter at least one result value before saving.',
            ]);
        }

        return redirect()
            ->route('results.create', $visitTestId)
            ->with('success', 'All results saved successfully.');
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
                    'test_name' => $result->patientVisitTest->test->name,
                ])
            );

            return $result;
        });

        if (!$result) {
            return back()->withErrors([
                'result' => 'Verified results cannot be edited directly. A revision workflow is required.',
            ]);
        }

        return redirect()
            ->route('results.create', $result->patient_visit_test_id)
            ->with('success', 'Test result updated successfully.');
    }


    // Verify an individual result and update test/visit status.
    public function verify($id)
    {
        $verification = DB::transaction(function () use ($id) {

            $result = TestResult::with([
                'patientVisitTest.patientVisit.patient',
                'patientVisitTest.test',
            ])
                ->lockForUpdate()
                ->findOrFail($id);

            if ($result->verified_at !== null) {
                return [
                    'response' => back()->with(
                        'success',
                        'This result is already verified.'
                    ),
                ];
            }

            if ($result->result_value === null || $result->result_value === '') {
                return [
                    'response' => back()->withErrors([
                        'result' => 'Enter a result value before verification.',
                    ]),
                ];
            }

            $visitTest = $result->patientVisitTest;
            $visit = $visitTest->patientVisit;

            // Verify result.
            $result->update([
                'result_status' => 'verified',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            // Activity log.
            ActivityLogger::log(
                action: 'verified',
                module: 'Test Results',
                description: 'Test result verified: '
                    . $result->parameter_name
                    . ' for patient: '
                    . $visit->patient->name,
                oldValues: [
                    'result_status' => 'pending',
                    'verified_by' => null,
                    'verified_at' => null,
                ],
                newValues: [
                    'result_id' => $result->id,
                    'visit_test_id' => $visitTest->id,
                    'visit_id' => $visit->id,
                    'visit_code' => $visit->visit_code,
                    'patient_id' => $visit->patient_id,
                    'patient_name' => $visit->patient->name,
                    'test_name' => $visitTest->test->name,
                    'parameter_name' => $result->parameter_name,
                    'result_value' => $result->result_value,
                    'unit' => $result->unit,
                    'reference_range' => $result->reference_range,
                    'verified_by' => auth()->id(),
                    'verified_at' => $result->verified_at,
                    'result_status' => 'verified',
                ]
            );

            // Check whether all results of this test are verified.
            $allResultsVerified = $visitTest->results()
                ->whereNull('verified_at')
                ->doesntExist();

            if (!$allResultsVerified) {
                return [
                    'response' => null,
                    'visit_id' => null,
                ];
            }

            // Mark test as completed.
            $visitTest->update([
                'status' => 'completed',
            ]);

            // Check whether all tests of this visit are completed.
            $allTestsCompleted = $visit->visitTests()
                ->where('status', '!=', 'completed')
                ->doesntExist();

            if ($allTestsCompleted) {

                $visit->update([
                    'visit_status' => 'completed',
                ]);

                return [
                    'response' => null,
                    'visit_id' => $visit->id,
                ];
            }

            return [
                'response' => null,
                'visit_id' => null,
            ];
        });

        if ($verification['response'] !== null) {
            return $verification['response'];
        }

        // Send email when all tests of the visit are completed.
        if (!empty($verification['visit_id'])) {
            $this->sendReportReadyNotification(
                $verification['visit_id']
            );
        }

        return back()->with(
            'success',
            'Test result verified successfully.'
        );
    }


    // Verify all unverified results of a test at once.
    public function verifyAll($visitTestId)
    {
        $verification = DB::transaction(function () use ($visitTestId) {

            $visitTest = PatientVisitTest::with([
                'patientVisit.patient',
                'test',
            ])
                ->lockForUpdate()
                ->findOrFail($visitTestId);

            $visit = $visitTest->patientVisit;

            $results = $visitTest->results()
                ->whereNull('verified_at')
                ->whereNotNull('result_value')
                ->where('result_value', '!=', '')
                ->lockForUpdate()
                ->get();

            if ($results->isEmpty()) {
                return [
                    'response' => back()->with(
                        'success',
                        'All results are already verified.'
                    ),
                ];
            }

            foreach ($results as $result) {

                // Verify result.
                $result->update([
                    'result_status' => 'verified',
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                ]);

                // Activity log.
                ActivityLogger::log(
                    action: 'verified',
                    module: 'Test Results',
                    description: 'Test result verified: '
                        . $result->parameter_name
                        . ' for patient: '
                        . $visit->patient->name,
                    oldValues: [
                        'result_status' => 'pending',
                        'verified_by' => null,
                        'verified_at' => null,
                    ],
                    newValues: [
                        'result_id' => $result->id,
                        'visit_test_id' => $visitTest->id,
                        'visit_id' => $visit->id,
                        'visit_code' => $visit->visit_code,
                        'patient_id' => $visit->patient_id,
                        'patient_name' => $visit->patient->name,
                        'test_name' => $visitTest->test->name,
                        'parameter_name' => $result->parameter_name,
                        'result_value' => $result->result_value,
                        'unit' => $result->unit,
                        'reference_range' => $result->reference_range,
                        'verified_by' => auth()->id(),
                        'verified_at' => $result->verified_at,
                        'result_status' => 'verified',
                    ]
                );
            }

            // Check whether all results of this test are verified.
            $allResultsVerified = $visitTest->results()
                ->whereNull('verified_at')
                ->doesntExist();

            if (!$allResultsVerified) {
                return [
                    'response' => null,
                    'visit_id' => null,
                ];
            }

            // Mark test as completed.
            $visitTest->update([
                'status' => 'completed',
            ]);

            // Check whether all tests of this visit are completed.
            $allTestsCompleted = $visit->visitTests()
                ->where('status', '!=', 'completed')
                ->doesntExist();

            if ($allTestsCompleted) {

                $visit->update([
                    'visit_status' => 'completed',
                ]);

                return [
                    'response' => null,
                    'visit_id' => $visit->id,
                ];
            }

            return [
                'response' => null,
                'visit_id' => null,
            ];
        });

        if ($verification['response'] !== null) {
            return $verification['response'];
        }

        // Send email when all tests of the visit are completed.
        if (!empty($verification['visit_id'])) {
            $this->sendReportReadyNotification(
                $verification['visit_id']
            );
        }

        return back()->with(
            'success',
            'All results verified successfully.'
        );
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
    // A notification failure must never break verification,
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
