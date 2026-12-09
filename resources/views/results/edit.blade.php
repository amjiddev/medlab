
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Test Result | MedLab</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #263445;
        }

        .main {
            max-width: 900px;
            margin: 35px auto;
            padding: 20px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px #00000008;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-top: 22px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .field input,
        .field textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d8e0e7;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .full { grid-column: 1 / -1; }

        .btn {
            display: inline-block;
            background: #197b83;
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .back { background: #64748b; }

        .info {
            background: #f5f8fa;
            padding: 14px;
            border-radius: 7px;
            margin-top: 15px;
            line-height: 1.8;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        @media(max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
        }
    </style>
</head>

<body>

<div class="main">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
        <div>
            <h1>Edit Test Result</h1>
            <p style="margin-top:7px;color:#718096;">Update an existing result parameter.</p>
        </div>

        <a href="{{ route('results.create', $result->patient_visit_test_id) }}" class="btn back">
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="panel">

        <h3>Patient Information</h3>

        <div class="info">
            <strong>Patient:</strong>
            {{ $result->patientVisitTest->patientVisit->patient->name ?? 'N/A' }}
            <br>

            <strong>Patient ID:</strong>
            {{ $result->patientVisitTest->patientVisit->patient->patient_code ?? 'N/A' }}
            <br>

            <strong>Test:</strong>
            {{ $result->patientVisitTest->test->name ?? 'N/A' }}
            <br>

            <strong>Result Status:</strong>
            {{ ucfirst($result->result_status) }}
        </div>

        <form method="POST" action="{{ route('results.update', $result->id) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="field">
                    <label>Parameter Name *</label>
                    <input
                        type="text"
                        name="parameter_name"
                        value="{{ old('parameter_name', $result->parameter_name) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label>Result Value</label>
                    <input
                        type="text"
                        name="result_value"
                        value="{{ old('result_value', $result->result_value) }}"
                    >
                </div>

                <div class="field">
                    <label>Unit</label>
                    <input
                        type="text"
                        name="unit"
                        value="{{ old('unit', $result->unit) }}"
                    >
                </div>

                <div class="field">
                    <label>Reference Range</label>
                    <input
                        type="text"
                        name="reference_range"
                        value="{{ old('reference_range', $result->reference_range) }}"
                    >
                </div>

                <div class="field full">
                    <label>Remarks</label>
                    <textarea name="remarks">{{ old('remarks', $result->remarks) }}</textarea>
                </div>

                <div class="field full">
                    <button type="submit" class="btn">Update Result</button>
                </div>

            </div>
        </form>

    </div>

</div>

</body>
</html>
