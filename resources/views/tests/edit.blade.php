<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laboratory Test | MedLab</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fa;
            color: #263b48;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #84939c;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dbe4e9;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #087e8b;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .parameter-section {
            grid-column: 1 / -1;
            margin-top: 5px;
        }

        .parameter-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .parameter-heading h3 {
            font-size: 17px;
            color: #073b4c;
            margin: 0;
        }

        .add-row-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #087e8b;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 23px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .add-row-btn:hover {
            background: #066671;
            transform: scale(1.05);
        }

        .parameter-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .parameter-row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr)) 35px;
            gap: 12px;
            align-items: end;
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #dbe5ef;
            border-radius: 10px;
        }

        .parameter-field label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #334155;
            margin-bottom: 9px;
        }

        .parameter-field input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dbe4e9;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
            background: white;
        }

        .parameter-field input:focus {
            border-color: #087e8b;
        }

        .remove-row-btn {
            width: 34px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 7px;
            font-size: 21px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .remove-row-btn:hover {
            background: #dc2626;
            color: white;
        }

        /* Sub Test Section */

        .subtest-block {
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #dbe5ef;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .subtest-heading {
            display: flex;
            gap: 12px;
            align-items: end;
            margin-bottom: 12px;
        }

        .subtest-heading .parameter-field {
            flex: 1;
            min-width: 0;
        }

        .subtest-parameters {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .add-sub-parameter-btn {
            margin-top: 12px;
            padding: 8px 14px;
            background: #e8f1ff;
            color: #2563a8;
            border: 1px solid #bfd9f5;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .add-sub-parameter-btn:hover {
            background: #d6e7ff;
        }

        .subtest-hint {
            color: #84939c;
            font-size: 12px;
            margin-top: 4px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }

        .checkbox-group input {
            width: auto;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .update-btn {
            padding: 13px 23px;
            background: #087e8b;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .update-btn:hover {
            background: #066671;
        }

        .back-btn {
            padding: 13px 20px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
        }

        .back-btn:hover {
            background: #475569;
        }

        .errors {
            padding: 13px 20px;
            background: #feecec;
            color: #bd4545;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .errors ul {
            margin: 8px 0 0 20px;
        }

        .success-message {
            padding: 13px;
            background: #e5f7ed;
            color: #16834b;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        @media(max-width: 800px) {
            .parameter-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .remove-row-btn {
                grid-column: 1 / -1;
                width: 100%;
            }
        }

        @media(max-width: 600px) {
            .container {
                margin: 15px auto;
                padding: 12px;
            }

            .card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width,
            .parameter-section {
                grid-column: auto;
            }

            .parameter-row {
                grid-template-columns: 1fr;
                padding: 15px;
            }

            .remove-row-btn {
                grid-column: auto;
            }

            .buttons {
                flex-direction: column;
            }

            .buttons button,
            .buttons a {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Edit Laboratory Test</h1>

        <p class="subtitle">
            Update laboratory test information, pricing and reference ranges.
        </p>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="errors">
                <strong>Please correct these errors:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $existingParameters = old(
                'parameters',
                $test->parameters->map(function ($parameter) {
                    return [
                        'parameter' => $parameter->parameter,
                        'unit' => $parameter->unit,
                        'nr_male' => $parameter->nr_male,
                        'nr_female' => $parameter->nr_female,
                    ];
                })->toArray()
            );

            if (empty($existingParameters)) {
                $existingParameters = [
                    [
                        'parameter' => '',
                        'unit' => '',
                        'nr_male' => '',
                        'nr_female' => '',
                    ]
                ];
            }

            $existingSubTests = old(
                'sub_tests',
                $test->subTests->map(function ($subTest) {
                    return [
                        'name' => $subTest->name,
                        'parameters' => $subTest->parameters->map(function ($parameter) {
                            return [
                                'parameter' => $parameter->parameter,
                                'unit' => $parameter->unit,
                                'nr_male' => $parameter->nr_male,
                                'nr_female' => $parameter->nr_female,
                            ];
                        })->toArray(),
                    ];
                })->toArray()
            );
        @endphp

        <form action="{{ route('tests.update', $test->id) }}" method="POST">

            @csrf
            @method('PUT')

            {{-- Tell controller that parameters were submitted --}}
            <input type="hidden" name="parameters_submitted" value="1">

            {{-- Tell controller that sub-tests were submitted --}}
            <input type="hidden" name="sub_tests_submitted" value="1">

            <div class="form-grid">

                <div class="form-group">
                    <label>Test Code *</label>
                    <input
                        type="text"
                        name="test_code"
                        value="{{ old('test_code', $test->test_code) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Test Name *</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $test->name) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Category *</label>
                    <input
                        type="text"
                        name="category"
                        value="{{ old('category', $test->category) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Default Price (PKR) *</label>
                    <input
                        type="number"
                        name="default_price"
                        value="{{ old('default_price', $test->default_price) }}"
                        min="0"
                        step="0.01"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Processing Time</label>
                    <input
                        type="text"
                        name="processing_time"
                        value="{{ old('processing_time', $test->processing_time) }}"
                        placeholder="Example: 24 Hours"
                    >
                </div>

                <div class="form-group full-width">
                    <label>Description</label>
                    <textarea
                        name="description"
                        rows="3"
                        placeholder="Enter test description"
                    >{{ old('description', $test->description) }}</textarea>
                </div>

                {{-- Test Parameters --}}

                <div class="parameter-section">

                    <div class="parameter-heading">

                        <h3>Test Parameter & Reference Range</h3>

                        <button
                            type="button"
                            class="add-row-btn"
                            id="addParameterBtn"
                            title="Add Parameter"
                            aria-label="Add Parameter"
                        >
                            +
                        </button>

                    </div>

                    <div class="parameter-container" id="parameterContainer">

                        @foreach($existingParameters as $index => $parameter)

                            <div class="parameter-row">

                                <div class="parameter-field">
                                    <label>Parameter</label>
                                    <input
                                        type="text"
                                        name="parameters[{{ $index }}][parameter]"
                                        value="{{ $parameter['parameter'] ?? '' }}"
                                        placeholder="Example: Hemoglobin"
                                    >
                                </div>

                                <div class="parameter-field">
                                    <label>Unit</label>
                                    <input
                                        type="text"
                                        name="parameters[{{ $index }}][unit]"
                                        value="{{ $parameter['unit'] ?? '' }}"
                                        placeholder="Example: g/dL"
                                    >
                                </div>

                                <div class="parameter-field">
                                    <label>NR (Male)</label>
                                    <input
                                        type="text"
                                        name="parameters[{{ $index }}][nr_male]"
                                        value="{{ $parameter['nr_male'] ?? '' }}"
                                        placeholder="Example: 13.5 - 17.5"
                                    >
                                </div>

                                <div class="parameter-field">
                                    <label>NR (Female)</label>
                                    <input
                                        type="text"
                                        name="parameters[{{ $index }}][nr_female]"
                                        value="{{ $parameter['nr_female'] ?? '' }}"
                                        placeholder="Example: 12.0 - 15.5"
                                    >
                                </div>

                                <button
                                    type="button"
                                    class="remove-row-btn"
                                    title="Remove Parameter"
                                    aria-label="Remove Parameter"
                                >
                                    &times;
                                </button>

                            </div>

                        @endforeach

                    </div>

                </div>

                {{-- Sub Test and Parameter --}}

                <div class="parameter-section">

                    <div class="parameter-heading">

                        <h3>Sub Test and Parameter</h3>

                        <button
                            type="button"
                            class="add-row-btn"
                            id="addSubTestBtn"
                            title="Add Sub Laboratory Test"
                            aria-label="Add Sub Laboratory Test"
                        >
                            +
                        </button>

                    </div>

                    <div id="subTestContainer">

                        @foreach($existingSubTests as $subIndex => $subTest)

                            <div class="subtest-block">

                                <div class="subtest-heading">

                                    <div class="parameter-field">
                                        <label>Sub Test Name</label>

                                        <input
                                            type="text"
                                            name="sub_tests[{{ $subIndex }}][name]"
                                            value="{{ $subTest['name'] ?? '' }}"
                                            placeholder="Example: Physical Examination"
                                        >
                                    </div>

                                    <button
                                        type="button"
                                        class="remove-row-btn remove-subtest-btn"
                                        title="Remove this sub test"
                                        aria-label="Remove this sub test"
                                    >
                                        &times;
                                    </button>

                                </div>

                                <div class="parameter-container subtest-parameters">

                                    @foreach($subTest['parameters'] as $paramIndex => $parameter)

                                        <div class="parameter-row">

                                            <div class="parameter-field">
                                                <label>Parameter</label>
                                                <input
                                                    type="text"
                                                    name="sub_tests[{{ $subIndex }}][parameters][{{ $paramIndex }}][parameter]"
                                                    value="{{ $parameter['parameter'] ?? '' }}"
                                                    placeholder="Example: Appearance"
                                                >
                                            </div>

                                            <div class="parameter-field">
                                                <label>Unit</label>
                                                <input
                                                    type="text"
                                                    name="sub_tests[{{ $subIndex }}][parameters][{{ $paramIndex }}][unit]"
                                                    value="{{ $parameter['unit'] ?? '' }}"
                                                    placeholder="Example: /HPF"
                                                >
                                            </div>

                                            <div class="parameter-field">
                                                <label>NR (Male)</label>
                                                <input
                                                    type="text"
                                                    name="sub_tests[{{ $subIndex }}][parameters][{{ $paramIndex }}][nr_male]"
                                                    value="{{ $parameter['nr_male'] ?? '' }}"
                                                    placeholder="Example: Clear"
                                                >
                                            </div>

                                            <div class="parameter-field">
                                                <label>NR (Female)</label>
                                                <input
                                                    type="text"
                                                    name="sub_tests[{{ $subIndex }}][parameters][{{ $paramIndex }}][nr_female]"
                                                    value="{{ $parameter['nr_female'] ?? '' }}"
                                                    placeholder="Example: Clear"
                                                >
                                            </div>

                                            <button
                                                type="button"
                                                class="remove-row-btn"
                                                title="Remove Parameter"
                                                aria-label="Remove Parameter"
                                            >
                                                &times;
                                            </button>

                                        </div>

                                    @endforeach

                                </div>

                                <button
                                    type="button"
                                    class="add-sub-parameter-btn"
                                >
                                    + Add Parameter
                                </button>

                            </div>

                        @endforeach

                    </div>

                    <p class="subtest-hint">
                        Sub tests have no separate price or processing time — they are part of this test.
                    </p>

                </div>

                {{-- Active Test --}}

                <div class="form-group full-width">

                    <label class="checkbox-group">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $test->is_active) ? 'checked' : '' }}
                        >

                        Active Test

                    </label>

                </div>

            </div>

            <div class="buttons">

                <button type="submit" class="update-btn">
                    Update Laboratory Test
                </button>

                <a href="{{ route('tests.index') }}" class="back-btn">
                    Back to Tests
                </a>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('parameterContainer');
    const addButton = document.getElementById('addParameterBtn');

    let rowIndex = {{ count($existingParameters) }};

    // Add parameter row
    addButton.addEventListener('click', function () {

        const row = document.createElement('div');

        row.className = 'parameter-row';

        row.innerHTML = `
            <div class="parameter-field">
                <label>Parameter</label>
                <input
                    type="text"
                    name="parameters[${rowIndex}][parameter]"
                    placeholder="Example: Hemoglobin"
                >
            </div>

            <div class="parameter-field">
                <label>Unit</label>
                <input
                    type="text"
                    name="parameters[${rowIndex}][unit]"
                    placeholder="Example: g/dL"
                >
            </div>

            <div class="parameter-field">
                <label>NR (Male)</label>
                <input
                    type="text"
                    name="parameters[${rowIndex}][nr_male]"
                    placeholder="Example: 13.5 - 17.5"
                >
            </div>

            <div class="parameter-field">
                <label>NR (Female)</label>
                <input
                    type="text"
                    name="parameters[${rowIndex}][nr_female]"
                    placeholder="Example: 12.0 - 15.5"
                >
            </div>

            <button
                type="button"
                class="remove-row-btn"
                title="Remove Parameter"
                aria-label="Remove Parameter"
            >
                &times;
            </button>
        `;

        container.appendChild(row);

        rowIndex++;
    });

    // Remove parameter row
    container.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-row-btn');

        if (!removeButton) {
            return;
        }

        const rows = container.querySelectorAll('.parameter-row');

        if (rows.length <= 1) {
            alert('At least one parameter row is required.');
            return;
        }

        removeButton.closest('.parameter-row').remove();
    });

    // Prevent submission of completely empty parameter rows.
    document.querySelector('form').addEventListener('submit', function () {

        const rows = container.querySelectorAll('.parameter-row');

        rows.forEach(function (row) {

            const parameterInput = row.querySelector(
                'input[name*="[parameter]"]'
            );

            const unitInput = row.querySelector(
                'input[name*="[unit]"]'
            );

            const maleInput = row.querySelector(
                'input[name*="[nr_male]"]'
            );

            const femaleInput = row.querySelector(
                'input[name*="[nr_female]"]'
            );

            const isEmpty = [
                parameterInput,
                unitInput,
                maleInput,
                femaleInput
            ].every(function (input) {
                return !input.value.trim();
            });

            if (isEmpty) {
                row.remove();
            }
        });

    });

    // Sub tests: each block has its own name and parameter rows.
    const subTestContainer = document.getElementById('subTestContainer');
    const addSubTestButton = document.getElementById('addSubTestBtn');

    // Next free sub-test index, from the highest index already
    // in the form, so a removed block never causes a clash.
    function nextSubTestIndex() {

        let highest = -1;

        subTestContainer
            .querySelectorAll('.subtest-block input[name^="sub_tests["]')
            .forEach(function (input) {

                const match = input.name.match(/sub_tests\[(\d+)\]/);

                if (match) {
                    highest = Math.max(highest, parseInt(match[1], 10));
                }

            });

        return highest + 1;
    }

    function createSubParameterRow(subIndex, paramIndex) {

        const row = document.createElement('div');

        row.className = 'parameter-row';

        row.innerHTML = `
            <div class="parameter-field">
                <label>Parameter</label>
                <input
                    type="text"
                    name="sub_tests[${subIndex}][parameters][${paramIndex}][parameter]"
                    placeholder="Example: Appearance"
                >
            </div>

            <div class="parameter-field">
                <label>Unit</label>
                <input
                    type="text"
                    name="sub_tests[${subIndex}][parameters][${paramIndex}][unit]"
                    placeholder="Example: /HPF"
                >
            </div>

            <div class="parameter-field">
                <label>NR (Male)</label>
                <input
                    type="text"
                    name="sub_tests[${subIndex}][parameters][${paramIndex}][nr_male]"
                    placeholder="Example: Clear"
                >
            </div>

            <div class="parameter-field">
                <label>NR (Female)</label>
                <input
                    type="text"
                    name="sub_tests[${subIndex}][parameters][${paramIndex}][nr_female]"
                    placeholder="Example: Clear"
                >
            </div>

            <button
                type="button"
                class="remove-row-btn"
                title="Remove Parameter"
                aria-label="Remove Parameter"
            >
                &times;
            </button>
        `;

        return row;
    }

    function createSubTestBlock(subIndex) {

        const block = document.createElement('div');

        block.className = 'subtest-block';

        block.innerHTML = `
            <div class="subtest-heading">
                <div class="parameter-field">
                    <label>Sub Test Name</label>
                    <input
                        type="text"
                        name="sub_tests[${subIndex}][name]"
                        placeholder="Example: Physical Examination"
                    >
                </div>

                <button
                    type="button"
                    class="remove-row-btn remove-subtest-btn"
                    title="Remove this sub test"
                    aria-label="Remove this sub test"
                >
                    &times;
                </button>
            </div>

            <div class="parameter-container subtest-parameters"></div>

            <button
                type="button"
                class="add-sub-parameter-btn"
            >
                + Add Parameter
            </button>
        `;

        block
            .querySelector('.subtest-parameters')
            .appendChild(createSubParameterRow(subIndex, 0));

        return block;
    }

    addSubTestButton.addEventListener('click', function () {

        subTestContainer.appendChild(
            createSubTestBlock(nextSubTestIndex())
        );

    });

    subTestContainer.addEventListener('click', function (event) {

        const removeSubTestButton = event.target.closest('.remove-subtest-btn');

        if (removeSubTestButton) {

            const block = removeSubTestButton.closest('.subtest-block');

            if (block) {
                block.remove();
            }

            return;
        }

        const addParameterButton = event.target.closest('.add-sub-parameter-btn');

        if (addParameterButton) {

            const block = addParameterButton.closest('.subtest-block');
            const parametersBox = block.querySelector('.subtest-parameters');

            // Read the sub-test index from the block's own name
            // input, so rows always land under the same sub-test
            // even after a block was removed.
            const nameInput = block.querySelector(
                'input[name^="sub_tests["][name$="[name]"]'
            );
            const subIndex = nameInput
                ? nameInput.name.match(/sub_tests\[(\d+)\]/)[1]
                : 0;

            // Next free parameter index in this block.
            let paramIndex = 0;

            parametersBox
                .querySelectorAll('.parameter-row input[name*="[parameter]"]')
                .forEach(function (input) {

                    const match = input.name.match(/\[parameters\]\[(\d+)\]/);

                    if (match) {
                        paramIndex = Math.max(
                            paramIndex,
                            parseInt(match[1], 10) + 1
                        );
                    }

                });

            parametersBox.appendChild(
                createSubParameterRow(subIndex, paramIndex)
            );

            return;
        }

        const removeButton = event.target.closest('.remove-row-btn');

        if (!removeButton) {
            return;
        }

        const parametersBox = removeButton.closest('.subtest-parameters');

        if (!parametersBox) {
            return;
        }

        const rows = parametersBox.querySelectorAll('.parameter-row');

        if (rows.length <= 1) {
            alert('At least one parameter row is required.');
            return;
        }

        removeButton.closest('.parameter-row').remove();

    });

});
</script>

</body>
</html>
