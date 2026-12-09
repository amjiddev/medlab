<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Slip | {{ $settings['lab_name'] ?? 'MedLab' }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px 45px;
            background: #eef2f5;
            font-family: Arial, sans-serif;
            color: #263238;
        }

        /* Main Registration Slip */
        .slip {
            width: 100%;
            max-width: 850px;
            margin: auto;
            background: #ffffff;
            padding: 40px 50px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        /* Laboratory Header - Same as Laboratory Report */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 5px 40px 18px;
            border-bottom: 3px solid #087f8c;
            margin-bottom: 25px;
        }

        .header-logo {
            flex: 0 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lab-logo {
            display: block;
            max-width: 110px;
            max-height: 85px;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        .header-details {
            flex: 1;
            min-width: 0;
            text-align: right;
        }

        .header-details h1 {
            color: #087f8c;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .header-details p {
            color: #64748b;
            font-size: 11px;
            line-height: 1.7;
            margin: 2px 0;
        }

        .contact-line {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px 12px;
        }

        /* Registration Slip Title */
        .slip-title {
            text-align: center;
            font-size: 19px;
            font-weight: bold;
            color: #087f8c;
            letter-spacing: 1px;
            padding: 12px 0;
            margin-bottom: 22px;
            border-bottom: 1px solid #dce5e9;
        }

        /* Sections */
        .section {
            margin-bottom: 22px;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            color: #ffffff;
            background: #087f8c;
            padding: 10px 14px;
            margin: 22px 0 12px;
            border-radius: 4px;
        }

        /* Information Grid */
        .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 20px;
            row-gap: 15px;
            padding: 12px 6px 15px;
        }

        .detail {
            display: flex;
            align-items: baseline;
            gap: 4px;
            min-width: 0;
            font-size: 11px;
            line-height: 1.6;
        }

        .detail strong {
            flex: 0 0 auto;
            color: #475569;
            font-size: 11px;
        }

        .detail span {
            min-width: 0;
            color: #263238;
            overflow-wrap: anywhere;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 12px;
        }

        table th {
            background: #e8f3f4;
            color: #263238;
            font-weight: bold;
            text-align: left;
            padding: 10px 8px;
            border: 1px solid #d5e1e5;
        }

        table td {
            padding: 9px 8px;
            border: 1px solid #d5e1e5;
            color: #334155;
            overflow-wrap: anywhere;
        }

        .text-right {
            text-align: right;
        }

        /* Financial Summary */
        .totals {
            width: 55%;
            margin-left: auto;
            margin-top: 15px;
            font-size: 12px;
        }

        .totals td {
            padding: 9px 8px;
        }

        .total-row {
            font-weight: bold;
            color: #263238;
        }

        .balance {
            color: #dc2626 !important;
            font-weight: bold;
        }

        /* Notes */
        .notes-content {
            padding: 8px 6px;
            font-size: 12px;
            line-height: 1.7;
            color: #334155;
            overflow-wrap: anywhere;
        }

        /* Footer */
        .footer {
            border-top: 1px solid #dce5e9;
            margin-top: 35px;
            padding-top: 20px;
            text-align: center;
            font-size: 11px;
            line-height: 1.7;
            color: #64748b;
        }

        .footer p {
            margin-bottom: 3px;
        }

        /* Action Buttons */
        .actions {
            max-width: 850px;
            margin: 20px auto;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
        }

        .actions button,
        .actions a {
            display: inline-block;
            padding: 11px 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .print-btn {
            background: #087f8c;
        }

        .back-btn {
            background: #334155;
        }

        .print-btn:hover {
            background: #066b76;
        }

        .back-btn:hover {
            background: #1e293b;
        }

        /* Tablet Responsive */
        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .slip {
                padding: 25px 22px;
            }

            .header {
                padding-left: 20px;
                padding-right: 20px;
                gap: 12px;
            }

            .lab-logo {
                max-width: 85px;
                max-height: 75px;
            }

            .header-details h1 {
                font-size: 18px;
            }

            .header-details p {
                font-size: 10px;
            }

            .details {
                column-gap: 12px;
            }
        }

        /* Mobile Responsive */
        @media (max-width: 480px) {
            body {
                padding: 8px;
            }

            .slip {
                padding: 20px 15px;
            }

            .header {
                flex-direction: column;
                gap: 12px;
            }

            .header-logo {
                justify-content: center;
            }

            .header-details {
                text-align: center;
                width: 100%;
            }

            .contact-line {
                justify-content: center;
            }

            .details {
                grid-template-columns: 1fr;
                row-gap: 12px;
            }

            .totals {
                width: 100%;
            }

            .actions {
                flex-direction: column;
                padding: 0 10px;
            }

            .actions button,
            .actions a {
                text-align: center;
                width: 100%;
            }

            table {
                font-size: 10px;
            }

            table th,
            table td {
                padding: 7px 5px;
            }
        }

        /* Print */
        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }

            body {
                padding: 0;
                background: #ffffff;
            }

            .slip {
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 20px 30px;
                box-shadow: none;
            }

            .header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                padding-left: 40px;
                padding-right: 40px;
            }

            .header-logo {
                justify-content: center;
            }

            .header-details {
                text-align: right;
            }

            .contact-line {
                justify-content: flex-end;
            }

            .actions {
                display: none !important;
            }

            .section-title,
            table th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .section,
            .totals,
            .footer {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<div class="slip">

    {{-- Laboratory Header: Controlled by Settings --}}
    @if(($settings['report_header_enabled'] ?? '1') == '1')

        <div class="header">

            {{-- Laboratory Logo --}}
            <div class="header-logo">

                @if(!empty($settings['lab_logo']))
                    <img
                        src="{{ asset('storage/' . $settings['lab_logo']) }}"
                        alt="Laboratory Logo"
                        class="lab-logo"
                    >
                @endif

            </div>

            {{-- Laboratory Details --}}
            <div class="header-details">

                <h1>
                    {{ $settings['lab_name'] ?? 'MEDLAB' }}
                </h1>

                <p class="contact-line">

                    @if(!empty($settings['lab_phone']))
                        <span>
                            <strong>Phone:</strong>
                            {{ $settings['lab_phone'] }}
                        </span>
                    @endif

                    @if(!empty($settings['lab_email']))
                        <span>
                            <strong>Email:</strong>
                            {{ $settings['lab_email'] }}
                        </span>
                    @endif

                </p>

                @if(!empty($settings['lab_address']))
                    <p>
                        {{ $settings['lab_address'] }}
                    </p>
                @endif

            </div>

        </div>

    @endif

    {{-- Registration Slip Title --}}
    <div class="slip-title">
        PATIENT REGISTRATION SLIP
    </div>

    {{-- Registration Information --}}
    <div class="section">

        <div class="section-title">
            Registration Information
        </div>

        <div class="details">

            <div class="detail">
                <strong>Patient ID:</strong>
                <span>{{ $visit->patient->patient_code ?? 'N/A' }}</span>
            </div>

            <div class="detail">
                <strong>Visit ID:</strong>
                <span>{{ $visit->visit_code ?? 'N/A' }}</span>
            </div>

            <div class="detail">
                <strong>Registration Date:</strong>
                <span>
                    {{ $visit->registration_date
                        ? \Carbon\Carbon::parse($visit->registration_date)->format('d M Y')
                        : 'N/A' }}
                </span>
            </div>

            <div class="detail">
                <strong>Payment Status:</strong>
                <span>{{ ucfirst($visit->payment_status ?? 'unpaid') }}</span>
            </div>

        </div>

    </div>

    {{-- Patient Information --}}
    <div class="section">

        <div class="section-title">
            Patient Information
        </div>

        <div class="details">

            <div class="detail">
                <strong>Name:</strong>
                <span>{{ $visit->patient->name ?? 'N/A' }}</span>
            </div>

            <div class="detail">
                <strong>Phone:</strong>
                <span>{{ $visit->patient->phone ?: 'N/A' }}</span>
            </div>

            <div class="detail">
                <strong>Email:</strong>
                <span>{{ $visit->patient->email ?: 'N/A' }}</span>
            </div>

            <div class="detail">
                <strong>Gender:</strong>
                <span>
                    {{ $visit->patient->gender
                        ? ucfirst($visit->patient->gender)
                        : 'N/A' }}
                </span>
            </div>

            <div class="detail">
                <strong>Age:</strong>
                <span>
                    {{ $visit->patient->age
                        ? $visit->patient->age . ' Years'
                        : 'N/A' }}
                </span>
            </div>

            <div class="detail">
                <strong>Referring Doctor:</strong>
                <span>{{ $visit->doctor->name ?? 'N/A' }}</span>
            </div>

            <div class="detail">
                <strong>Address:</strong>
                <span>{{ $visit->patient->address ?: 'N/A' }}</span>
            </div>

        </div>

    </div>

    {{-- Selected Laboratory Tests --}}
    <div class="section">

        <div class="section-title">
            Selected Laboratory Tests
        </div>

        <table>

            <thead>
                <tr>
                    <th style="width: 8%;">#</th>
                    <th style="width: 22%;">Test Code</th>
                    <th>Test Name</th>
                    <th class="text-right" style="width: 22%;">Price (PKR)</th>
                </tr>
            </thead>

            <tbody>

                @forelse($visit->visitTests as $index => $visitTest)

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $visitTest->test->test_code ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $visitTest->test->name ?? 'N/A' }}
                        </td>

                        <td class="text-right">
                            {{ number_format($visitTest->final_price ?? 0, 2) }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" style="text-align: center;">
                            No laboratory tests found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        {{-- Financial Summary --}}
        <table class="totals">

            <tbody>

                <tr>
                    <td>Subtotal</td>
                    <td class="text-right">
                        Rs. {{ number_format($visit->subtotal ?? 0, 2) }}
                    </td>
                </tr>

                <tr>
                    <td>Discount</td>
                    <td class="text-right">
                        Rs. {{ number_format($visit->discount ?? 0, 2) }}
                    </td>
                </tr>

                <tr>
                    <td class="total-row">
                        Total Amount
                    </td>

                    <td class="text-right total-row">
                        Rs. {{ number_format($visit->total_amount ?? 0, 2) }}
                    </td>
                </tr>

                <tr>
                    <td>Paid Amount</td>
                    <td class="text-right">
                        Rs. {{ number_format($visit->paid_amount ?? 0, 2) }}
                    </td>
                </tr>

                <tr>
                    <td class="balance">
                        Remaining Balance
                    </td>

                    <td class="text-right balance">
                        Rs. {{ number_format($visit->remaining_balance ?? 0, 2) }}
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    {{-- Notes --}}
    @if(!empty($visit->notes))

        <div class="section">

            <div class="section-title">
                Notes
            </div>

            <div class="notes-content">
                {{ $visit->notes }}
            </div>

        </div>

    @endif

    {{-- Footer --}}
    <div class="footer">

        <p>
            {{ $settings['report_footer'] ?? 'Thank you for choosing MEDLAB.' }}
        </p>

        <p>
            Please keep this slip for future reference.
        </p>

        <p>
            Generated on: {{ now()->format('d M Y, h:i A') }}
        </p>

    </div>

</div>

{{-- Action Buttons --}}
<div class="actions">

    <button
        type="button"
        class="print-btn"
        onclick="window.print()"
    >
        Print Registration Slip
    </button>

    <a
        href="{{ route('registration.index') }}"
        class="back-btn"
    >
        Back to Registration
    </a>

</div>

</body>
</html>
