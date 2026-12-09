<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientVisit;
use App\Models\PatientVisitTest;
use App\Models\Doctor;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Dashboard Statistics
        $stats = [
            'totalPatients' => Patient::count(),

            'todayRegistrations' => PatientVisit::whereDate(
                'registration_date',
                today()
            )->count(),

            'pendingTests' => PatientVisitTest::where(
                'status',
                'pending'
            )->count(),

            'completedTests' => PatientVisitTest::where(
                'status',
                'completed'
            )->count(),

            'todayRevenue' => Payment::whereDate(
                'payment_date',
                today()
            )->sum('amount'),

            'totalDoctors' => Doctor::count(),
        ];

        // Per Page Selection
        $perPage = (int) $request->input('per_page', 10);

        // Allow only 10, 25, 50, 100
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        // Recent Patient Registrations with Pagination
        $recentRegistrations = PatientVisit::with([
            'patient',
            'doctor',
        ])
            ->latest('registration_date')
            ->paginate($perPage)
            ->withQueryString();

        return view('dashboard', compact(
            'stats',
            'recentRegistrations',
            'perPage'
        ));
    }
}
