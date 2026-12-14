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
            font-size: 10px;
            color: #263238;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #111827;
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
            color: #111827;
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
            color: #111827;
        }

        .section-title {
            background: #e8f4f5;
            padding: 6px 8px;
            font-size: 13px;
            font-weight: bold;
            color: #111827;
            margin-top: 10px;
            margin-bottom: 6px;
        }

        .section-title .section-date {
            float: right;
            font-size: 10px;
            font-weight: normal;
            color: #475569;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #d5dfe2;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f0f5f6;
            color: #111827;
        }

        .info-table td {
            width: 50%;
        }

        .test-heading {
            color: #111827;
            font-weight: bold;
            font-size: 13px;
            background: #e8f4f5;
            padding: 5px 8px;
            margin-top: 10px;
            margin-bottom: 6px;
        }

        .verified {
            color: #111827;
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

    {{-- Patient Information --}}
    <div class="section-title">
        Patient Information
        <span class="section-date"><strong>Report Date:</strong> {{ now()->format('d M Y') }}</span>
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
            <colgroup>
                <col style="width: 40%">
                <col style="width: 20%">
                <col style="width: 15%">
                <col style="width: 25%">
            </colgroup>
            <thead>
                <tr>
                    <th>Parameter</th>
                    <th>Result</th>
                    <th>Unit</th>
                    <th>Reference Range</th>
                </tr>
            </thead>

            <tbody>
                @foreach($visitTest->results->whereNull('sub_test_name') as $result)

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

        {{-- Sub-test results under their own heading, in the
             order of the test's sub-tests. Results saved under
             a sub-test name that no longer exists (renamed or
             removed after saving) still show, last. --}}
        @php
            $subResultGroups = $visitTest->results
                ->whereNotNull('sub_test_name')
                ->groupBy('sub_test_name');

            $subTestOrder = ($visitTest->test?->subTests ?? collect())
                ->pluck('name')
                ->all();

            $subResultGroups = $subResultGroups->sortBy(
                function ($results, $name) use ($subTestOrder) {
                    $position = array_search($name, $subTestOrder);
                    return $position === false ? 999 : $position;
                }
            );
        @endphp

        @foreach($subResultGroups as $subTestName => $subResults)

            <h3 class="test-heading">
                {{ $subTestName }}
            </h3>

            <table>
                <colgroup>
                    <col style="width: 40%">
                    <col style="width: 20%">
                    <col style="width: 15%">
                    <col style="width: 25%">
                </colgroup>
                <thead>
                    <tr>
                        <th>Parameter</th>
                        <th>Result</th>
                        <th>Unit</th>
                        <th>Reference Range</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($subResults as $result)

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

        @endforeach

    @endforeach

    {{-- Report Footer --}}
    <div class="footer">

        <p>
            Please contact the laboratory for any clarification.
        </p>

        @if(!empty($settings['report_footer']))
            <p>{{ $settings['report_footer'] }}</p>
        @endif

    </div>

</body>
</html>
