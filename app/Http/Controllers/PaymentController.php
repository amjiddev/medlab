<?php

namespace App\Http\Controllers;

use App\Models\PatientVisit;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * Display outstanding balances, payment history
     * and financial summary.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'date_from' => ['nullable', 'date'],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
            'payment_method' => [
                'nullable',
                'in:cash,bank_transfer,card,online_payment',
            ],
            'visits_per_page' => [
                'nullable',
                'integer',
                'in:10,25,50,100',
            ],
            'payments_per_page' => [
                'nullable',
                'integer',
                'in:10,25,50,100',
            ],
        ]);

        $search = $filters['search'] ?? null;
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;
        $paymentMethod = $filters['payment_method'] ?? null;

        // Independent pagination settings
        $visitsPerPage = (int) ($filters['visits_per_page'] ?? 10);
        $paymentsPerPage = (int) ($filters['payments_per_page'] ?? 10);

        // Outstanding Patient Payments
        $visits = PatientVisit::with([
            'patient',
            'payments',
        ])
            ->where('remaining_balance', '>', 0)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('visit_code', 'like', "%{$search}%")
                        ->orWhereHas('patient', function ($patientQuery) use ($search) {
                            $patientQuery
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('patient_code', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('registration_date')
            ->paginate(
                $visitsPerPage,
                ['*'],
                'visits_page'
            )
            ->withQueryString();

        // Base query for Payment History and Filtered Collection
        $paymentQuery = Payment::query()
            ->when($search, function ($query, $search) {
                $query->whereHas('patientVisit', function ($visitQuery) use ($search) {
                    $visitQuery->where('visit_code', 'like', "%{$search}%")
                        ->orWhereHas('patient', function ($patientQuery) use ($search) {
                            $patientQuery
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('patient_code', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->when($dateFrom, function ($query, $dateFrom) {
                $query->whereDate('payment_date', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query, $dateTo) {
                $query->whereDate('payment_date', '<=', $dateTo);
            })
            ->when($paymentMethod, function ($query, $paymentMethod) {
                $query->where('payment_method', $paymentMethod);
            });

        // Total collection for selected filters
        $filteredCollection = (clone $paymentQuery)->sum('amount');

        // Total matching payment records
        $filteredPaymentCount = (clone $paymentQuery)->count();

        // Payment Method Summary
        $paymentMethodSummary = [
            'cash' => (clone $paymentQuery)
                ->where('payment_method', 'cash')
                ->sum('amount'),

            'bank_transfer' => (clone $paymentQuery)
                ->where('payment_method', 'bank_transfer')
                ->sum('amount'),

            'card' => (clone $paymentQuery)
                ->where('payment_method', 'card')
                ->sum('amount'),

            'online_payment' => (clone $paymentQuery)
                ->where('payment_method', 'online_payment')
                ->sum('amount'),
        ];

        // Payment History with independent pagination
        $payments = (clone $paymentQuery)
            ->with([
                'patientVisit.patient',
                'receiver',
            ])
            ->latest('payment_date')
            ->paginate(
                $paymentsPerPage,
                ['*'],
                'payments_page'
            )
            ->withQueryString();

        // Today's Collection
        $todayCollection = Payment::whereDate('payment_date', today())
            ->sum('amount');

        // Monthly Collection
        $monthlyCollection = Payment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        // Overall Collection
        $totalCollection = Payment::sum('amount');

        // Total Outstanding Balance
        $totalOutstanding = PatientVisit::where('remaining_balance', '>', 0)
            ->sum('remaining_balance');

        return view('payments.index', compact(
            'visits',
            'payments',
            'search',
            'dateFrom',
            'dateTo',
            'paymentMethod',
            'visitsPerPage',
            'paymentsPerPage',
            'todayCollection',
            'monthlyCollection',
            'totalCollection',
            'totalOutstanding',
            'filteredCollection',
            'filteredPaymentCount',
            'paymentMethodSummary'
        ));
    }

    /**
     * Receive a new payment and record its audit history.
     */
    public function store(Request $request, $visitId)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'payment_method' => [
                'required',
                'in:cash,bank_transfer,card,online_payment',
            ],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data, $visitId) {

            $visit = PatientVisit::with('patient')
                ->lockForUpdate()
                ->findOrFail($visitId);

            $remainingBalance = round((float) $visit->remaining_balance, 2);
            $previousPaidAmount = round((float) $visit->paid_amount, 2);
            $previousBalance = $remainingBalance;

            // Capture previous payment status BEFORE updating the visit.
            $previousPaymentStatus = $visit->payment_status;

            $paymentAmount = round((float) $data['amount'], 2);

            if ($remainingBalance <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'This visit has no outstanding balance.',
                ]);
            }

            if ($paymentAmount > $remainingBalance) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed the remaining balance.',
                ]);
            }

            $newPaidAmount = round(
                $previousPaidAmount + $paymentAmount,
                2
            );

            $newBalance = round(
                (float) $visit->total_amount - $newPaidAmount,
                2
            );

            $newPaymentStatus = $newBalance <= 0
                ? 'paid'
                : 'partial';

            // Create payment record.
            $payment = $visit->payments()->create([
                'amount' => $paymentAmount,
                'payment_method' => $data['payment_method'],
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'payment_date' => now(),
                'received_by' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            // Update visit payment summary.
            $visit->update([
                'paid_amount' => $newPaidAmount,
                'remaining_balance' => $newBalance,
                'payment_status' => $newPaymentStatus,
            ]);

            // Record payment activity.
            ActivityLogger::log(
                action: 'payment_received',
                module: 'Payments',
                description: 'Payment received for patient: '
                    . $visit->patient->name
                    . ' | Amount: Rs. '
                    . number_format($paymentAmount, 2),

                oldValues: [
                    'paid_amount' => $previousPaidAmount,
                    'remaining_balance' => $previousBalance,
                    'payment_status' => $previousPaymentStatus,
                ],

                newValues: [
                    'payment_id' => $payment->id,
                    'visit_id' => $visit->id,
                    'visit_code' => $visit->visit_code,
                    'patient_id' => $visit->patient_id,
                    'patient_code' => $visit->patient->patient_code,
                    'amount' => $paymentAmount,
                    'payment_method' => $payment->payment_method,
                    'transaction_reference' => $payment->transaction_reference,
                    'received_by' => auth()->id(),
                    'paid_amount' => $newPaidAmount,
                    'remaining_balance' => $newBalance,
                    'payment_status' => $newPaymentStatus,
                ]
            );
        });

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment received successfully.');
    }

    /**
     * Display an individual payment receipt.
     */
    public function receipt($paymentId)
    {
        $payment = Payment::with([
            'patientVisit.patient',
            'patientVisit.doctor',
            'receiver',
        ])->findOrFail($paymentId);

        $settings = Setting::pluck('value', 'key')->toArray();

        return view('payments.receipt', compact(
            'payment',
            'settings'
        ));
    }
}
