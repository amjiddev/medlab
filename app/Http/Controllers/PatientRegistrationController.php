<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRegistrationRequest;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Test;
use App\Services\ActivityLogger;
use App\Services\PhoneNumberNormalizer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PatientRegistrationController extends Controller
{
    public function index()
    {
        $doctors = Doctor::where('is_active', true)
            ->orderBy('name')
            ->get();

        $tests = Test::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('registration.index', compact('doctors', 'tests'));
    }

    public function store(StorePatientRegistrationRequest $request)
    {
        $data = $request->validated();

        $result = DB::transaction(function () use ($data) {

            // Normalize phone number for reliable patient matching.
            $normalizedPhone = PhoneNumberNormalizer::normalize(
                $data['phone'] ?? null
            );

            // Search patient independently by normalized phone and email.
            $patientByPhone = null;
            $patientByEmail = null;

            if ($normalizedPhone) {
                $patientByPhone = Patient::where(
                    'phone_normalized',
                    $normalizedPhone
                )->first();
            }

            if (!empty($data['email'])) {
                $patientByEmail = Patient::where('email', $data['email'])
                    ->first();
            }

            // Prevent merging two different patient records.
            if (
                $patientByPhone
                && $patientByEmail
                && $patientByPhone->id !== $patientByEmail->id
            ) {
                throw ValidationException::withMessages([
                    'phone' => 'This phone number and email belong to different patients. Please verify patient details.',
                    'email' => 'This email and phone number belong to different patients. Please verify patient details.',
                ]);
            }

            // Reuse the matching patient if available.
            $patient = $patientByPhone ?? $patientByEmail;

            // Create a new patient if no match exists.
            if (!$patient) {

                $patient = Patient::create([
                    'patient_code' => 'PAT-' . strtoupper(Str::random(8)),
                    'name' => $data['name'],
                    'phone' => $data['phone'] ?? null,
                    'phone_normalized' => $normalizedPhone,
                    'email' => $data['email'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'date_of_birth' => $data['date_of_birth'] ?? null,
                    'age' => $data['age'] ?? null,
                    'address' => $data['address'] ?? null,
                    'notes' => $data['notes'] ?? null,
                ]);

            } else {

                // Update only submitted, non-empty patient information.
                $patientData = [
                    'name' => $data['name'],
                ];

                foreach ([
                    'phone',
                    'email',
                    'gender',
                    'date_of_birth',
                    'age',
                    'address',
                    'notes',
                ] as $field) {

                    if (
                        array_key_exists($field, $data)
                        && $data[$field] !== null
                        && $data[$field] !== ''
                    ) {
                        $patientData[$field] = $data[$field];
                    }
                }

                // Keep normalized phone synchronized with original phone.
                if (
                    array_key_exists('phone', $data)
                    && $data['phone'] !== null
                    && $data['phone'] !== ''
                ) {
                    $patientData['phone_normalized'] = $normalizedPhone;
                }

                $patient->update($patientData);
            }

            // Fetch selected active tests.
            $tests = Test::whereIn('id', $data['tests'])
                ->where('is_active', true)
                ->get();

            if ($tests->count() !== count($data['tests'])) {
                throw ValidationException::withMessages([
                    'tests' => 'One or more selected tests are unavailable or inactive.',
                ]);
            }

            // Calculate registration amount.
            $subtotal = $tests->sum('default_price');

            $discount = (float) ($data['discount'] ?? 0);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Discount cannot be greater than subtotal.',
                ]);
            }

            $totalAmount = $subtotal - $discount;

            $paidAmount = (float) ($data['paid_amount'] ?? 0);

            if ($paidAmount > $totalAmount) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Paid amount cannot be greater than total amount.',
                ]);
            }

            $remainingBalance = $totalAmount - $paidAmount;

            $paymentStatus = $remainingBalance <= 0
                ? 'paid'
                : ($paidAmount > 0 ? 'partial' : 'unpaid');

            // Create a new visit.
            $visit = $patient->visits()->create([
                'visit_code' => 'VIS-' . strtoupper(Str::random(10)),
                'doctor_id' => $data['doctor_id'] ?? null,
                'registration_date' => $data['registration_date'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'remaining_balance' => $remainingBalance,
                'payment_status' => $paymentStatus,
                'visit_status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            // Save selected tests with price snapshots.
            foreach ($tests as $test) {
                $visit->visitTests()->create([
                    'test_id' => $test->id,
                    'test_price' => $test->default_price,
                    'discount' => 0,
                    'final_price' => $test->default_price,
                    'status' => 'pending',
                ]);
            }

            // Record initial payment.
            if ($paidAmount > 0) {
                $visit->payments()->create([
                    'amount' => $paidAmount,
                    'payment_method' => 'cash',
                    'payment_date' => now(),
                    'received_by' => auth()->id(),
                    'notes' => 'Initial registration payment',
                ]);
            }

            // Record registration activity.
            ActivityLogger::log(
                action: 'created',
                module: 'Registration',
                description: 'Patient visit registered successfully.',
                newValues: [
                    'patient_id' => $patient->id,
                    'patient_code' => $patient->patient_code,
                    'visit_id' => $visit->id,
                    'visit_code' => $visit->visit_code,
                    'test_ids' => $tests->pluck('id')->toArray(),
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                ]
            );

            return $visit;
        });

        return redirect()
            ->route('registration.index')
            ->with(
                'success',
                'Patient registered successfully. Patient ID: '
                . $result->patient->patient_code
                . ' | Visit ID: '
                . $result->visit_code
            );
    }
}
