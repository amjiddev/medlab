<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt | MedLab</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #263238;
            padding: 30px;
        }

        .receipt {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 40px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #111827;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .logo {
            max-width: 110px;
            max-height: 85px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .header h1 {
            color: #111827;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
            font-size: 13px;
            margin-top: 5px;
        }

        .receipt-title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin: 25px 0;
            color: #0f172a;
        }

        .receipt-number {
            background: #ffffff;
            color: #047857;
            padding: 12px;
            text-align: center;
            border-radius: 6px;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .details td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        .details td:first-child {
            width: 40%;
            font-weight: bold;
            color: #475569;
        }

        .amount-box {
            background: #ffffff;
            border: 1px solid #99f6e4;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 25px 0;
        }

        .amount-box span {
            display: block;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .amount-box strong {
            color: #111827;
            font-size: 30px;
        }

        .footer {
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
            margin-top: 30px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        .actions {
            text-align: center;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 22px;
            background: #0f766e;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            margin: 5px;
        }

        .btn-secondary {
            background: #475569;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .receipt {
                border: none;
                border-radius: 0;
                max-width: 100%;
                padding: 20px;
            }

            .actions {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="header">

        @if(!empty($settings['lab_logo']))
            <img
                src="{{ asset('storage/' . $settings['lab_logo']) }}"
                alt="Laboratory Logo"
                class="logo"
            >
        @endif

        <h1>{{ $settings['lab_name'] ?? 'MedLab Diagnostic Center' }}</h1>

        <p>{{ $settings['lab_address'] ?? '' }}</p>

        <p>
            Phone: {{ $settings['lab_phone'] ?? '' }}
            |
            Email: {{ $settings['lab_email'] ?? '' }}
        </p>

    </div>

    <div class="receipt-title">
        PAYMENT RECEIPT
    </div>

    <div class="receipt-number">
        Receipt No: PAY-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
    </div>

    <table class="details">

        <tr>
            <td>Patient Name</td>
            <td>{{ $payment->patientVisit->patient->name }}</td>
        </tr>

        <tr>
            <td>Patient ID</td>
            <td>{{ $payment->patientVisit->patient->patient_code }}</td>
        </tr>

        <tr>
            <td>Visit ID</td>
            <td>{{ $payment->patientVisit->visit_code }}</td>
        </tr>

        <tr>
            <td>Phone</td>
            <td>{{ $payment->patientVisit->patient->phone ?? 'N/A' }}</td>
        </tr>

        <tr>
            <td>Payment Date</td>
            <td>{{ $payment->payment_date?->format('d M Y, h:i A') ?? 'N/A' }}</td>
        </tr>

        <tr>
            <td>Payment Method</td>
            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
        </tr>

        <tr>
            <td>Transaction Reference</td>
            <td>{{ $payment->transaction_reference ?? 'N/A' }}</td>
        </tr>

        <tr>
            <td>Received By</td>
            <td>{{ $payment->receiver->name ?? 'Admin' }}</td>
        </tr>

    </table>

    <div class="amount-box">
        <span>Amount Received</span>
        <strong>Rs. {{ number_format((float) $payment->amount, 2) }}</strong>
    </div>

    <table class="details">

        <tr>
            <td>Total Visit Amount</td>
            <td>Rs. {{ number_format((float) $payment->patientVisit->total_amount, 2) }}</td>
        </tr>

        <tr>
            <td>Total Paid Amount</td>
            <td>Rs. {{ number_format((float) $payment->patientVisit->paid_amount, 2) }}</td>
        </tr>

        <tr>
            <td>Remaining Balance</td>
            <td>Rs. {{ number_format((float) $payment->patientVisit->remaining_balance, 2) }}</td>
        </tr>

        <tr>
            <td>Payment Status</td>
            <td>{{ ucfirst($payment->patientVisit->payment_status) }}</td>
        </tr>

    </table>

    @if($payment->notes)
        <p>
            <strong>Notes:</strong> {{ $payment->notes }}
        </p>
    @endif

    <div class="footer">
        <p>{{ $settings['report_footer'] ?? 'Thank you for choosing our laboratory.' }}</p>
        <p>This is a computer-generated payment receipt.</p>
    </div>

    <div class="actions">
        <button class="btn" onclick="window.print()">Print Receipt</button>

        <a href="{{ route('payments.index') }}" class="btn btn-secondary">
            Back to Payments
        </a>
    </div>

</div>

</body>
</html>
