<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $settings['lab_name'] ?? 'MedLab' }} Laboratory Report</title>

    <style>
        @page {
            margin: 25px;
            size: A4 portrait;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #263238;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #087e8b;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .lab-logo {
            width: 100px;
            height: auto;
            max-height: 85px;
            margin-bottom: 8px;
        }

        .header h1 {
            color: #087e8b;
            font-size: 27px;
            margin: 0;
        }

        .header p {
            margin: 3px 0;
            color: #555;
        }

        .report-title {
            text-align: center;
            font-size: 17px;
            font-weight: bold;
            margin: 20px 0;
            color: #087e8b;
        }

        .section-title {
            background: #e8f4f5;
            padding: 8px;
            font-weight: bold;
            color: #087e8b;
            margin-top: 16px;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #d5dfe2;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #f0f5f6;
        }

        .info-table td {
            width: 50%;
        }

        .test-heading {
            color: #087e8b;
            font-size: 13px;
            margin-top: 15px;
            margin-bottom: 7px;
        }

        .verified {
            color: #16804a;
            font-weight: bold;
        }

        .signature {
            margin-top: 55px;
            text-align: right;
        }

        .signature-line {
            border-top: 1px solid #333;
            display: inline-block;
            width: 180px;
            padding-top: 6px;
            text-align: center;
        }

        .footer {
            border-top: 1px solid #ccc;
            margin-top: 35px;
            padding-top: 8px;
            text-align: center;
            font-size: 9px;
            color: #777;
        }

        .report-header-text {
            margin-top: 8px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    {{-- Laboratory Header: Controlled by Settings --}}
    @if(($settings['report_header_enabled'] ?? '1') == '1')

        <div class="header">

            @if(!empty($settings['lab_logo']))
                @php
                    $logoPath = public_path('storage/' . $settings['lab_logo']);
                @endphp

                @if(file_exists($logoPath))
                    <img
                        src="{{ $logoPath }}"
                        alt="Laboratory Logo"
                        class="lab-logo"
                    >
                @endif
            @endif

            <h1>{{ $settings['lab_name'] ?? 'MEDLAB' }}</h1>

            @if(!empty($settings['lab_address']))
                <p>{{ $settings['lab_address'] }}</p>
            @endif

            @if(!empty($settings['lab_phone']))
                <p>Phone: {{ $settings['lab_phone'] }}</p>
            @endif

            @if(!empty($settings['lab_email']))
                <p>Email: {{ $settings['lab_email'] }}</p>
            @endif

            @if(!empty($settings['report_header']))
                <p class="report-header-text">
                    {{ $settings['report_header'] }}
                </p>
            @endif

        </div>

    @endif

    {{-- Report Title --}}
    <div class="report-title">
        LABORATORY TEST REPORT
    </div>

    {{-- Patient Information --}}
    <div class="section-title">
        Patient Information
    </div>

    <table class="info-table">
        <tr>
            <td>
                <strong>Patient ID:</strong>
                {{ $visit->patient->patient_code ?? 'N/A' }}
            </td>
            <td>
                <strong>Patient Name:</strong>
                {{ $visit->patient->name ?? 'N/A' }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>Gender:</strong>
                {{ ucfirst($visit->patient->gender ?? 'Not provided') }}
            </td>
            <td>
                <strong>Age:</strong>
                {{ $visit->patient->age ?? 'Not provided' }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>Phone:</strong>
                {{ $visit->patient->phone ?? 'Not provided' }}
            </td>
            <td>
                <strong>Referring Doctor:</strong>
                {{ $visit->doctor->name ?? 'Not provided' }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>Registration Date:</strong>
                {{ $visit->registration_date
                    ? \Carbon\Carbon::parse($visit->registration_date)->format('d M Y')
                    : 'N/A' }}
            </td>
            <td>
                <strong>Report Date:</strong>
                {{ now()->format('d M Y') }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>Report Status:</strong>
                <span class="verified">Verified</span>
            </td>
            <td></td>
        </tr>
    </table>

    {{-- Laboratory Test Results --}}
    <div class="section-title">
        Laboratory Test Results
    </div>

    @foreach($visit->visitTests as $visitTest)

        <h3 class="test-heading">
            {{ $visitTest->test->name ?? 'Laboratory Test' }}
        </h3>

        <table>
            <thead>
                <tr>
                    <th>Parameter</th>
                    <th>Result</th>
                    <th>Unit</th>
                    <th>Reference Range</th>
                </tr>
            </thead>

            <tbody>
                @foreach($visitTest->results as $result)

                    <tr>
                        <td>{{ $result->parameter_name }}</td>

                        <td>
                            <strong>{{ $result->result_value }}</strong>
                        </td>

                        <td>{{ $result->unit ?? '-' }}</td>

                        <td>{{ $result->reference_range ?? '-' }}</td>
                    </tr>

                    @if($result->remarks)
                        <tr>
                            <td colspan="4">
                                <strong>Remarks:</strong>
                                {{ $result->remarks }}
                            </td>
                        </tr>
                    @endif

                @endforeach
            </tbody>
        </table>

        <p>
            <strong>Verified By:</strong>
            {{ $visitTest->results->first()?->verifier?->name ?? 'Authorized Lab Staff' }}
        </p>

    @endforeach

    {{-- Authorized Signature --}}
    <div class="signature">

        <div class="signature-line">

            <strong>
                {{ $settings['authorized_signature'] ?? 'Authorized Person' }}
            </strong>

            <br>

            Authorized Signature

        </div>

    </div>

    {{-- Report Footer --}}
    <div class="footer">

        <p>
            This is a computer-generated laboratory report.
            Please contact the laboratory for any clarification.
        </p>

        @if(!empty($settings['report_footer']))
            <p>{{ $settings['report_footer'] }}</p>
        @endif

    </div>

</body>
</html>
