<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laboratory Report | {{ $settings['lab_name'] ?? 'MedLab' }}</title>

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

        .report {
            width: 100%;
            max-width: 850px;
            margin: auto;
            background: #ffffff;
            padding: 40px 50px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        /* Laboratory Header */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 5px 40px 18px;
            border-bottom: 3px solid #111827;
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
            color: #111827;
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

        /* Report Title */
        .report-title {
            text-align: center;
            font-size: 19px;
            font-weight: bold;
            color: #111827;
            letter-spacing: 1px;
            padding: 12px 0;
            margin-bottom: 22px;
            border-bottom: 1px solid #dce5e9;
        }

        /* Section Titles */
        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: bold;
            color: #111827;
            background: #e8f3f4;
            padding: 7px 12px;
            margin: 12px 0 8px;
            border-radius: 4px;
        }

        .section-title .section-date {
            font-size: 10px;
            font-weight: normal;
            color: #475569;
            white-space: nowrap;
        }

        /* Patient Information - 2 Columns */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 16px;
            row-gap: 10px;
            padding: 10px 6px 12px;
        }

        .info-item {
            display: flex;
            align-items: baseline;
            gap: 4px;
            min-width: 0;
            font-size: 10px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .info-item strong {
            display: inline;
            flex: 0 0 auto;
            color: #475569;
            font-size: 10px;
        }

        .info-item span {
            min-width: 0;
            color: #263238;
            overflow-wrap: anywhere;
        }

        /* Test Heading */
        .test-heading {
            font-size: 13px;
            font-weight: bold;
            color: #111827;
            background: #e8f3f4;
            margin: 12px 0 6px;
            padding: 6px 10px;
            border-radius: 4px;
        }

        /* Results Table - fixed column widths so every test table aligns */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 12px;
            font-size: 11px;
        }

        table th {
            background: #e8f3f4;
            color: #263238;
            font-weight: bold;
            text-align: left;
            padding: 8px;
            border: 1px solid #d5e1e5;
        }

        table td {
            padding: 7px 8px;
            border: 1px solid #d5e1e5;
            color: #334155;
            overflow-wrap: anywhere;
        }

        .remarks {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-style: italic;
        }

        .verification {
            text-align: right;
            font-size: 11px;
            color: #64748b;
            margin: 10px 0 18px;
        }

        /* Footer */
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            border-top: 1px solid #dce5e9;
            margin-top: 35px;
            padding-top: 20px;
            font-size: 11px;
            color: #64748b;
        }

        .footer p {
            margin-bottom: 6px;
        }

        .signature {
            min-width: 150px;
            text-align: center;
            color: #263238;
        }

        .signature strong {
            display: block;
            border-bottom: 1px solid #64748b;
            padding-bottom: 8px;
            margin-bottom: 7px;
        }

        .footer-message {
            text-align: center;
            font-size: 11px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            margin-top: 20px;
            padding-top: 12px;
        }

        /* Action Buttons */
        .action-buttons {
            max-width: 850px;
            margin: 20px auto;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .action-buttons a,
        .action-buttons button {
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

        .download-btn {
            background: #087f8c;
        }

        .print-btn {
            background: #334155;
        }

        .download-btn:hover {
            background: #066b76;
        }

        .print-btn:hover {
            background: #1e293b;
        }

        /* Tablet Responsive */
        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .report {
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

            .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                column-gap: 10px;
            }
        }

        /* Mobile Responsive */
        @media (max-width: 480px) {
            body {
                padding: 8px;
            }

            .report {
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

            .info-grid {
                grid-template-columns: 1fr;
                row-gap: 14px;
            }

            .info-item {
                font-size: 12px;
            }

            .footer {
                flex-direction: column;
                align-items: stretch;
            }

            .signature {
                margin-top: 20px;
                align-self: flex-end;
            }

            .action-buttons {
                flex-direction: column;
                padding: 0 10px;
            }

            .action-buttons a,
            .action-buttons button {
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
            /* margin: 0 removes the browser's default print
               header and footer (date, title, URL, page number).
               The .report padding below keeps the content
               away from the paper edges. */
            @page {
                size: A4;
                margin: 0;
            }

            body {
                padding: 0;
                background: #ffffff;
            }

            .report {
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

            .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .info-item {
                overflow-wrap: anywhere;
            }

            .action-buttons {
                display: none !important;
            }

            .section-title,
            table th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .test-heading,
            table,
            .verification,
            .footer {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <div class="report">

        {{-- Laboratory Header: Controlled by Settings --}}
        @if(($settings['report_header_enabled'] ?? '1') == '1')

            <div class="header">

                <div class="header-logo">
                    @if(!empty($settings['lab_logo']))
                        <img
                            src="{{ asset('storage/' . $settings['lab_logo']) }}"
                            alt="Laboratory Logo"
                            class="lab-logo"
                        >
                    @endif
                </div>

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

        {{-- Patient Information --}}
        <div class="section-title">
            <span>Patient Information</span>
            <span class="section-date"><strong>Report Date:</strong> {{ now()->format('d M Y') }}</span>
        </div>

        <div class="info-grid">

            <div class="info-item">
                <strong>Patient ID:</strong>
                <span>{{ $visit->patient->patient_code ?? 'N/A' }}</span>
            </div>

            <div class="info-item">
                <strong>Patient Name:</strong>
                <span>{{ $visit->patient->name ?? 'N/A' }}</span>
            </div>

            <div class="info-item">
                <strong>Gender:</strong>
                <span>{{ ucfirst($visit->patient->gender ?? 'Not provided') }}</span>
            </div>

            <div class="info-item">
                <strong>Age:</strong>
                <span>{{ $visit->patient->age ?? 'Not provided' }}</span>
            </div>

            <div class="info-item">
                <strong>Phone:</strong>
                <span>{{ $visit->patient->phone ?? 'Not provided' }}</span>
            </div>

            <div class="info-item">
                <strong>Ref. Doctor:</strong>
                <span>{{ $visit->doctor->name ?? 'Not provided' }}</span>
            </div>

        </div>

        {{-- Laboratory Results --}}
        <div class="section-title">
            Laboratory Results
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
                            <td>
                                {{ $result->parameter_name }}
                            </td>

                            <td>
                                <strong>{{ $result->result_value }}</strong>
                            </td>

                            <td>
                                {{ $result->unit ?? '-' }}
                            </td>

                            <td>
                                {{ $result->reference_range ?? '-' }}
                            </td>
                        </tr>

                        @if($result->remarks)
                            <tr>
                                <td colspan="4" class="remarks">
                                    Remarks: {{ $result->remarks }}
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
                                <td>
                                    {{ $result->parameter_name }}
                                </td>

                                <td>
                                    <strong>{{ $result->result_value }}</strong>
                                </td>

                                <td>
                                    {{ $result->unit ?? '-' }}
                                </td>

                                <td>
                                    {{ $result->reference_range ?? '-' }}
                                </td>
                            </tr>

                            @if($result->remarks)
                                <tr>
                                    <td colspan="4" class="remarks">
                                        Remarks: {{ $result->remarks }}
                                    </td>
                                </tr>
                            @endif

                        @endforeach

                    </tbody>

                </table>

            @endforeach

        @endforeach

        @if(!empty($settings['report_footer']))
            <div class="footer-message">
                {{ $settings['report_footer'] }}
            </div>
        @endif

    </div>

    {{-- Download and Print Buttons --}}
    <div class="action-buttons">

        <a
            href="{{ route('reports.download', $visit->id) }}{{ !empty($selectedTests) ? '?tests=' . $selectedTests : '' }}"
            class="download-btn"
        >
            Download PDF
        </a>

        <button
            type="button"
            class="print-btn"
            onclick="window.print()"
        >
            Print Laboratory Report
        </button>

    </div>

</body>
</html>
