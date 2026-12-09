<?php

namespace App\Http\Controllers;

use App\Models\PatientVisit;
use App\Models\Setting;

class RegistrationSlipController extends Controller
{
    public function show($id)
    {
        $visit = PatientVisit::with([
            'patient',
            'doctor',
            'visitTests.test',
            'payments',
        ])->findOrFail($id);

        // Load laboratory settings.
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('registration.slip', compact('visit', 'settings'));
    }
}
