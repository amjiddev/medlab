<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient History | MedLab</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #263746;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .topbar h1 {
            font-size: 26px;
        }

        .topbar p {
            color: #718096;
            margin-top: 7px;
            font-size: 14px;
        }

        .back-btn {
            display: inline-block;
            background: #087f8c;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 6px;
            font-size: 13px;
            transition: 0.2s;
        }

        .back-btn:hover {
            background: #066671;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            border: 1px solid #edf1f5;
        }

        .card h2 {
            font-size: 19px;
            margin-bottom: 24px;
            color: #123b46;
        }

        /* Patient Information */

        .patient-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px 22px;
        }

        .detail {
            min-width: 0;
        }

        .detail label {
            display: block;
            color: #718096;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .detail strong {
            display: block;
            font-size: 14px;
            color: #263746;
            overflow-wrap: anywhere;
        }

        /* Registration History */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th,
        td {
            padding: 14px 13px;
            border-bottom: 1px solid #edf0f3;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            background: #f5f8fa;
            color: #526575;
            font-weight: bold;
        }

        tbody tr:hover {
            background: #fafcfd;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e8f5f5;
            color: #087f8c;
            font-size: 11px;
            text-transform: capitalize;
        }

        .slip-btn {
            display: inline-block;
            padding: 8px 12px;
            background: #087f8c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            transition: 0.2s;
        }

        .slip-btn:hover {
            background: #066671;
        }

        .empty {
            text-align: center;
            color: #718096;
            padding: 25px;
        }

        /* Responsive */

        @media(max-width: 1000px) {
            .patient-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 800px) {
            .main {
                padding: 20px;
            }

            .topbar h1 {
                font-size: 23px;
            }

            .card {
                padding: 20px;
            }
        }

        @media(max-width: 600px) {
            .main {
                padding: 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .patient-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

    {{-- Shared Admin Sidebar --}}
    @include('layouts.admin-sidebar')

    <main class="main">

        <!-- Page Header -->

        <div class="topbar">

            <div>
                <h1>Patient Visit History</h1>

                <p>
                    Complete registration and payment records
                </p>
            </div>

            <a href="{{ route('patients.index') }}" class="back-btn">
                Back to Patients
            </a>

        </div>

        <!-- Patient Information -->

        <section class="card">

            <h2>Patient Information</h2>

            <div class="patient-grid">

                <div class="detail">
                    <label>Patient ID</label>
                    <strong>{{ $patient->patient_code }}</strong>
                </div>

                <div class="detail">
                    <label>Patient Name</label>
                    <strong>{{ $patient->name }}</strong>
                </div>

                <div class="detail">
                    <label>Phone Number</label>
                    <strong>{{ $patient->phone ?: 'Not provided' }}</strong>
                </div>

                <div class="detail">
                    <label>Email</label>
                    <strong>{{ $patient->email ?: 'Not provided' }}</strong>
                </div>

                <div class="detail">
                    <label>Gender</label>
                    <strong>{{ $patient->gender ?: 'Not provided' }}</strong>
                </div>

                <div class="detail">
                    <label>Age</label>
                    <strong>
                        {{ $patient->age !== null ? $patient->age . ' years' : 'Not provided' }}
                    </strong>
                </div>

                <div class="detail">
                    <label>Date of Birth</label>

                    <strong>
                        {{ $patient->date_of_birth
                            ? \Carbon\Carbon::parse($patient->date_of_birth)->format('d M Y')
                            : 'Not provided' }}
                    </strong>
                </div>

                <div class="detail">
                    <label>Address</label>
                    <strong>{{ $patient->address ?: 'Not provided' }}</strong>
                </div>

                <div class="detail">
                    <label>Total Visits</label>
                    <strong>{{ $patient->visits->count() }}</strong>
                </div>

            </div>

        </section>

        <!-- Registration History -->

        <section class="card">

            <h2>Registration History</h2>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Visit ID</th>
                            <th>Registration Date</th>
                            <th>Doctor</th>
                            <th>Total Amount</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($patient->visits as $visit)

                            <tr>

                                <td>
                                    {{ $visit->visit_code }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($visit->registration_date)->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $visit->doctor->name ?? 'Walk-in' }}
                                </td>

                                <td>
                                    Rs. {{ number_format($visit->total_amount, 2) }}
                                </td>

                                <td>
                                    Rs. {{ number_format($visit->paid_amount, 2) }}
                                </td>

                                <td>
                                    Rs. {{ number_format($visit->remaining_balance, 2) }}
                                </td>

                                <td>
                                    <span class="badge">
                                        {{ $visit->payment_status }}
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('registration.slip', $visit->id) }}"
                                        target="_blank"
                                        class="slip-btn"
                                    >
                                        View Slip
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty">
                                    No visit history found for this patient.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</body>
</html>
