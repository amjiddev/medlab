<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Test Result | MedLab</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #263445;
        }

        /* Full Width Page */

        .main {
            width: 100%;
            max-width: none;
            margin: 0 auto;
            padding: 28px 32px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .header h1 {
            font-size: 25px;
        }

        .header p {
            margin-top: 7px;
            color: #718096;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            background: #197b83;
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #14666d;
        }

        .panel {
            background: white;
            padding: 24px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px #00000008;
        }

        .panel h3 {
            margin-bottom: 18px;
            font-size: 18px;
        }

        /* Patient Details */

        .details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .detail {
            padding: 13px;
            background: #f5f8fa;
            border-radius: 6px;
            overflow-wrap: anywhere;
        }

        .detail small {
            display: block;
            color: #718096;
            margin-bottom: 6px;
        }

        .detail strong {
            font-size: 14px;
        }

        /* Parameter Card */

        .parameter-card {
            border: 1px solid #e1e8ef;
            border-radius: 8px;
            padding: 16px;
            margin-top: 14px;
            overflow: hidden;
        }

        /* Sub Test Heading */

        .subtest-heading {
            margin: 22px 0 4px;
            font-size: 16px;
            color: #073b4c;
        }

        .parameter-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .parameter-heading h4 {
            color: #263445;
            font-size: 15px;
        }

        /* All Fields In One Horizontal Row */

        .parameter-entry-grid {
            display: grid;
            grid-template-columns:
                minmax(130px, 1.05fr)
                minmax(80px, .65fr)
                minmax(170px, 1.35fr)
                minmax(100px, .75fr)
                minmax(140px, 1fr)
                minmax(150px, 1.1fr)
                auto;
            gap: 12px;
            align-items: end;
            min-width: 1050px;
        }

        .parameter-field {
            min-width: 0;
        }

        .parameter-field label {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .parameter-value {
            min-height: 42px;
            display: flex;
            align-items: center;
            background: #f5f8fa;
            padding: 10px;
            border-radius: 6px;
            color: #263445;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .parameter-field input {
            width: 100%;
            height: 42px;
            padding: 10px;
            border: 1px solid #d8e0e7;
            border-radius: 6px;
            font-size: 13px;
            font-family: Arial, sans-serif;
            outline: none;
        }

        .parameter-field input:focus {
            border-color: #197b83;
            box-shadow: 0 0 0 2px #197b8315;
        }

        .save-btn {
            height: 42px;
            background: #197b83;
            color: white;
            padding: 0 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .save-btn:hover {
            background: #14666d;
        }

        .save-all-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }

        .save-all-btn {
            background: #197b83;
            color: white;
            padding: 12px 22px;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .save-all-btn:hover {
            background: #14666d;
        }

        a.edit-btn {
            display: inline-block;
            background: #e6f2f3;
            color: #197b83;
            padding: 7px 14px;
            border: 1px solid #bfe0e2;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
        }

        a.edit-btn:hover {
            background: #d2e9eb;
            text-decoration: none;
        }

        /* Status Labels */


        .pending {
            color: #a16207;
            background: #fef3c7;
            padding: 7px 11px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        /* Messages */

        .success {
            background: #e1f7eb;
            color: #167044;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .errors div {
            margin-top: 5px;
        }

        .empty-message {
            color: #718096;
            line-height: 1.6;
            padding: 10px 0;
        }

        /* Added Results History */

        .result-row {
            padding: 15px;
            border: 1px solid #e5eaf0;
            border-radius: 7px;
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .result-row p {
            overflow-wrap: anywhere;
        }

        .result-row a {
            color: #197b83;
            font-weight: bold;
            text-decoration: none;
        }

        .result-row a:hover {
            text-decoration: underline;
        }

        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }




        .reference-note {
            color: #64748b;
            font-size: 12px;
            margin-top: 7px;
        }

        /* Single-line result detail */

        .result-line {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            gap: 6px 20px;
            font-size: 14px;
            line-height: 1.6;
        }






        /* Horizontal Scroll On Smaller Screens */

        .parameter-scroll {
            width: 100%;
            overflow-x: auto;
            padding-bottom: 5px;
        }

        .parameter-scroll::-webkit-scrollbar {
            height: 7px;
        }

        .parameter-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        @media(max-width: 900px) {
            .main {
                padding: 20px;
            }

            .details {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 600px) {
            .main {
                padding: 12px;
            }

            .panel {
                padding: 16px;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
            }

            .header .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="main">

    <!-- Header -->
    <div class="header">

        <div>
            <h1>Enter Test Result</h1>

            <p>
                Add results for the predefined laboratory test parameters.
            </p>
        </div>

        <a href="{{ route('results.index') }}" class="btn">
            Back to Results
        </a>

    </div>

    <!-- Success Message -->
    @if(session('success'))

        <div class="success">
            {{ session('success') }}
        </div>

    @endif

    <!-- Validation Errors -->
    @if($errors->any())

        <div class="errors">

            <strong>Please correct the following errors:</strong>

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    <!-- Patient Information -->
    <div class="panel">

        <h3>Patient & Test Information</h3>

        <div class="details">

            <div class="detail">
                <small>Patient Name</small>
                <strong>
                    {{ $visitTest->patientVisit->patient->name ?? 'N/A' }}
                </strong>
            </div>

            <div class="detail">
                <small>Patient ID</small>
                <strong>
                    {{ $visitTest->patientVisit->patient->patient_code ?? 'N/A' }}
                </strong>
            </div>

            <div class="detail">
                <small>Visit ID</small>
                <strong>
                    {{ $visitTest->patientVisit->visit_code ?? 'N/A' }}
                </strong>
            </div>

            <div class="detail">
                <small>Test Name</small>
                <strong>
                    {{ $visitTest->test->name ?? 'N/A' }}
                </strong>
            </div>

            <div class="detail">
                <small>Doctor</small>
                <strong>
                    {{ $visitTest->patientVisit->doctor->name ?? 'Not assigned' }}
                </strong>
            </div>

            <div class="detail">
                <small>Test Status</small>
                <strong>
                    {{ ucfirst($visitTest->status ?? 'Pending') }}
                </strong>
            </div>

        </div>

    </div>

    <!-- Test Parameters -->
    <div class="panel">

        @php
            // A main parameter matches only results with no
            // sub-test name; a sub-test parameter matches only
            // results saved under its own sub-test name.
            $mainResultFor = function ($parameter) use ($visitTest) {
                return $visitTest->results->first(function ($result) use ($parameter) {
                    return $result->parameter_name === $parameter->parameter
                        && $result->sub_test_name === null;
                });
            };

            $hasPendingParameter = $visitTest->test
                ? $visitTest->test->parameters->contains(function ($parameter) use ($mainResultFor) {
                    return !$mainResultFor($parameter);
                })
                : false;

            $hasPendingSubParameter = $visitTest->test
                ? $visitTest->test->subTests->contains(function ($subTest) use ($visitTest) {
                    return $subTest->parameters->contains(function ($parameter) use ($visitTest, $subTest) {
                        return !$visitTest->results->first(function ($result) use ($parameter, $subTest) {
                            return $result->parameter_name === $parameter->parameter
                                && $result->sub_test_name === $subTest->name;
                        });
                    });
                })
                : false;

            $hasUnverifiedResult = $visitTest->results->contains(function ($result) {
                return !$result->verified_at && !empty($result->result_value);
            });

            $hasVerifiedResult = $visitTest->results->contains(function ($result) {
                return (bool) $result->verified_at;
            });
        @endphp

        <h3>Test Parameters & Results</h3>

        <form
            method="POST"
            action="{{ route('results.storeAll', $visitTest->id) }}"
        >

            @csrf

            @forelse($visitTest->test?->parameters ?? [] as $parameter)

            @php
                $patient = $visitTest->patientVisit->patient;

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

                $existingResult = $mainResultFor($parameter);
            @endphp

            <div class="parameter-card">

                <div class="parameter-heading">

                    <h4>
                        {{ $parameter->parameter }}
                    </h4>

                    @if($existingResult)

                        @if(!$existingResult->verified_at)
                            <span class="pending">Result Added</span>
                        @endif

                    @else

                        <span class="pending">Awaiting Result</span>

                    @endif

                </div>

                <div class="parameter-scroll">

                    <div class="parameter-entry-grid">

                        <!-- Parameter Name -->
                        <div class="parameter-field">

                            <label>Parameter Name</label>

                            <div class="parameter-value">
                                {{ $parameter->parameter }}
                            </div>

                        </div>

                        <!-- Unit -->
                        <div class="parameter-field">

                            <label>Unit</label>

                            <div class="parameter-value">
                                {{ $parameter->unit ?: 'N/A' }}
                            </div>

                        </div>

                        <!-- Reference Range -->
                        <div class="parameter-field">

                            <label>Reference Range</label>

                            <div class="parameter-value">
                                {{ $referenceRange ?: 'Not defined' }}
                            </div>

                        </div>

                        <!-- Patient Gender -->
                        <div class="parameter-field">

                            <label>Patient Gender</label>

                            <div class="parameter-value">
                                {{ $patient->gender ?? $patient->sex ?? 'Not specified' }}
                            </div>

                        </div>

                        @if($existingResult)

                            <!-- Existing Result Value -->
                            <div class="parameter-field">

                                <label>Result Value</label>

                                <div class="parameter-value">
                                    {{ $existingResult->result_value ?? 'Not entered' }}
                                    {{ $existingResult->unit }}
                                </div>

                            </div>

                            <!-- Existing Remarks -->
                            <div class="parameter-field">

                                <label>Remarks</label>

                                <div class="parameter-value">
                                    {{ $existingResult->remarks ?: 'N/A' }}
                                </div>

                            </div>

                            @if(!$existingResult->verified_at)

                                <!-- Existing Result Actions -->
                                <div class="parameter-field">

                                    <label>Action</label>

                                    <div class="actions">

                                        <a class="edit-btn" href="{{ route('results.edit', $existingResult->id) }}">
                                            Edit
                                        </a>

                                    </div>

                                </div>

                            @endif

                        @else

                            <!-- Result Value -->
                            <div class="parameter-field">

                                <label>Result Value *</label>

                                <input
                                    type="text"
                                    name="results[{{ $parameter->id }}][result_value]"
                                    value="{{ old('results.' . $parameter->id . '.result_value') }}"
                                    placeholder="Enter result"
                                >

                            </div>

                            <!-- Remarks -->
                            <div class="parameter-field">

                                <label>Remarks</label>

                                <input
                                    type="text"
                                    name="results[{{ $parameter->id }}][remarks]"
                                    value="{{ old('results.' . $parameter->id . '.remarks') }}"
                                    placeholder="Enter remarks"
                                >

                            </div>

                            <!-- Save Note -->
                            <div class="parameter-field">

                                <label>Action</label>

                                <span style="color:#94a3b8;font-size:12px;">
                                    Saved with Save All
                                </span>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <p class="empty-message">
                @if($visitTest->test)
                    No parameters have been configured for this test.
                    Please add parameters from Test Management first.
                @else
                    This test is unavailable — it was deleted from Test Management.
                    Saved results can still be completed with Save All.
                @endif
            </p>

        @endforelse

        {{-- Sub Test Parameters & Results --}}
        @foreach($visitTest->test?->subTests ?? [] as $subTest)

            <h4 class="subtest-heading">
                {{ $subTest->name }}
            </h4>

            @foreach($subTest->parameters as $parameter)

            @php
                $patient = $visitTest->patientVisit->patient;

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

                $existingResult = $visitTest->results->first(function ($result) use ($parameter, $subTest) {
                    return $result->parameter_name === $parameter->parameter
                        && $result->sub_test_name === $subTest->name;
                });
            @endphp

            <div class="parameter-card">

                <div class="parameter-heading">

                    <h4>
                        {{ $parameter->parameter }}
                    </h4>

                    @if($existingResult)

                        @if(!$existingResult->verified_at)
                            <span class="pending">Result Added</span>
                        @endif

                    @else

                        <span class="pending">Awaiting Result</span>

                    @endif

                </div>

                <div class="parameter-scroll">

                    <div class="parameter-entry-grid">

                        <!-- Parameter Name -->
                        <div class="parameter-field">

                            <label>Parameter Name</label>

                            <div class="parameter-value">
                                {{ $parameter->parameter }}
                            </div>

                        </div>

                        <!-- Unit -->
                        <div class="parameter-field">

                            <label>Unit</label>

                            <div class="parameter-value">
                                {{ $parameter->unit ?: 'N/A' }}
                            </div>

                        </div>

                        <!-- Reference Range -->
                        <div class="parameter-field">

                            <label>Reference Range</label>

                            <div class="parameter-value">
                                {{ $referenceRange ?: 'Not defined' }}
                            </div>

                        </div>

                        <!-- Patient Gender -->
                        <div class="parameter-field">

                            <label>Patient Gender</label>

                            <div class="parameter-value">
                                {{ $patient->gender ?? $patient->sex ?? 'Not specified' }}
                            </div>

                        </div>

                        @if($existingResult)

                            <!-- Existing Result Value -->
                            <div class="parameter-field">

                                <label>Result Value</label>

                                <div class="parameter-value">
                                    {{ $existingResult->result_value ?? 'Not entered' }}
                                    {{ $existingResult->unit }}
                                </div>

                            </div>

                            <!-- Existing Remarks -->
                            <div class="parameter-field">

                                <label>Remarks</label>

                                <div class="parameter-value">
                                    {{ $existingResult->remarks ?: 'N/A' }}
                                </div>

                            </div>

                            @if(!$existingResult->verified_at)

                                <!-- Existing Result Actions -->
                                <div class="parameter-field">

                                    <label>Action</label>

                                    <div class="actions">

                                        <a class="edit-btn" href="{{ route('results.edit', $existingResult->id) }}">
                                            Edit
                                        </a>

                                    </div>

                                </div>

                            @endif

                        @else

                            <!-- Result Value -->
                            <div class="parameter-field">

                                <label>Result Value *</label>

                                <input
                                    type="text"
                                    name="sub_results[{{ $parameter->id }}][result_value]"
                                    value="{{ old('sub_results.' . $parameter->id . '.result_value') }}"
                                    placeholder="Enter result"
                                >

                            </div>

                            <!-- Remarks -->
                            <div class="parameter-field">

                                <label>Remarks</label>

                                <input
                                    type="text"
                                    name="sub_results[{{ $parameter->id }}][remarks]"
                                    value="{{ old('sub_results.' . $parameter->id . '.remarks') }}"
                                    placeholder="Enter remarks"
                                >

                            </div>

                            <!-- Save Note -->
                            <div class="parameter-field">

                                <label>Action</label>

                                <span style="color:#94a3b8;font-size:12px;">
                                    Saved with Save All
                                </span>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

            @endforeach

        @endforeach

            @if($hasPendingParameter || $hasPendingSubParameter || $hasUnverifiedResult)

                <div class="save-all-row">

                    <button type="submit" class="save-all-btn">
                        Save All Results
                    </button>

                </div>

            @endif

        </form>

    </div>

    <!-- Added Result History -->
    @if($hasVerifiedResult)
    <div class="panel">

        <h3>Added Result Parameters</h3>

        @forelse($visitTest->results as $result)

            <div class="result-row">

                <div class="result-line">

                    @if($result->sub_test_name)

                        <span>
                            {{ $result->sub_test_name }}:
                        </span>

                    @endif

                    <strong>
                        {{ $result->parameter_name }}
                    </strong>

                    <span>
                        Result:
                        {{ $result->result_value ?? 'Not entered' }}
                        {{ $result->unit }}
                    </span>

                    @if($result->reference_range)

                        <span>
                            Reference Range:
                            {{ $result->reference_range }}
                        </span>

                    @endif

                    @if($result->remarks)

                        <span>
                            Remarks: {{ $result->remarks }}
                        </span>

                    @endif

                    <span>
                        Status:
                        {{ ($result->result_status ?? 'pending') === 'verified' ? 'Completed' : ucfirst($result->result_status ?? 'Pending') }}
                    </span>

                </div>

                @if(!$result->verified_at)

                    <div class="actions">

                        <a class="edit-btn" href="{{ route('results.edit', $result->id) }}">
                            Edit
                        </a>

                    </div>

                @endif

            </div>

        @empty

            <p class="empty-message">
                No result parameters added yet.
            </p>

        @endforelse

    </div>
    @endif

</div>

</body>
</html>
