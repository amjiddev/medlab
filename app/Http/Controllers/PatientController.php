<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Services\PhoneNumberNormalizer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    // Display all patients with search and pagination.
    public function index(Request $request)
    {
        $search = $request->input('search');

        $perPage = (int) $request->input('per_page', 10);

        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $patients = Patient::query()
            ->withCount('visits')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('patient_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('patients.index', compact(
            'patients',
            'search',
            'perPage'
        ));
    }

    // Display patient edit form.
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);

        return view('patients.edit', compact('patient'));
    }

    // Update patient information.
    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'gender' => [
                'nullable',
                Rule::in(['male', 'female', 'other']),
            ],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        // Keep normalized phone consistent with registration matching.
        $data['phone_normalized'] = !empty($data['phone'])
            ? PhoneNumberNormalizer::normalize($data['phone'])
            : null;

        $patient->update($data);

        return redirect()
            ->route('patients.index', $request->only('search', 'per_page'))
            ->with('success', 'Patient record updated successfully.');
    }

    // Soft delete patient without permanently removing database record.
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);

        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient record deleted successfully.');
    }

    // Display complete visit history of a patient.
    public function history($id)
    {
        $patient = Patient::with([
            'visits' => function ($query) {
                $query->latest('registration_date');
            },
            'visits.doctor',
            'visits.visitTests.test',
            'visits.payments',
        ])->findOrFail($id);

        return view('patients.history', compact('patient'));
    }
}
