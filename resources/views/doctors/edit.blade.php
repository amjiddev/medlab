
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor | MedLab</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            color: #263445;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        h1 { font-size: 25px; margin-bottom: 8px; }

        .subtitle {
            color: #718096;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .field input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce3ea;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        .field input:focus {
            border-color: #087f8c;
        }

        .full { grid-column: 1 / -1; }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 14px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button, .back-btn {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button {
            background: #087f8c;
            color: white;
        }

        .back-btn {
            background: #e8edf2;
            color: #344054;
        }

        .errors {
            background: #feecec;
            color: #bd4545;
            padding: 13px 30px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        @media(max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
            .container { margin: 15px auto; }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Edit Doctor</h1>
        <p class="subtitle">Update doctor information in MedLab.</p>

        @if($errors->any())
            <div class="errors">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('doctors.update', $doctor->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="field">
                    <label>Doctor Code *</label>
                    <input type="text" name="doctor_code"
                           value="{{ old('doctor_code', $doctor->doctor_code) }}"
                           required>
                </div>

                <div class="field">
                    <label>Doctor Name *</label>
                    <input type="text" name="name"
                           value="{{ old('name', $doctor->name) }}"
                           required>
                </div>

                <div class="field">
                    <label>Qualification</label>
                    <input type="text" name="qualification"
                           value="{{ old('qualification', $doctor->qualification) }}">
                </div>

                <div class="field">
                    <label>Specialization</label>
                    <input type="text" name="specialization"
                           value="{{ old('specialization', $doctor->specialization) }}">
                </div>

                <div class="field">
                    <label>Clinic / Hospital</label>
                    <input type="text" name="clinic_name"
                           value="{{ old('clinic_name', $doctor->clinic_name) }}">
                </div>

                <div class="field">
                    <label>Phone</label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $doctor->phone) }}">
                </div>

                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email"
                           value="{{ old('email', $doctor->email) }}">
                </div>

                <div class="field">
                    <label>Address</label>
                    <input type="text" name="address"
                           value="{{ old('address', $doctor->address) }}">
                </div>

                <div class="field full">
                    <label class="checkbox">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $doctor->is_active) ? 'checked' : '' }}>
                        Active Doctor
                    </label>
                </div>

            </div>

            <div class="actions">
                <button type="submit">Update Doctor</button>

                <a href="{{ route('doctors.index') }}" class="back-btn">
                    Back to Doctors
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>
