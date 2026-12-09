<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    // Fields to maintain in activity history.
    private function auditFields(): array
    {
        return [
            'doctor_code',
            'name',
            'qualification',
            'specialization',
            'clinic_name',
            'phone',
            'email',
            'address',
            'is_active',
        ];
    }

    // Display all doctors.
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Per-page selection.
        $perPage = (int) $request->input('per_page', 10);

        // Allow only these values.
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $doctors = Doctor::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('doctor_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('specialization', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('doctors.index', compact(
            'doctors',
            'search',
            'perPage'
        ));
    }

    // Store a new doctor.
    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_code' => ['required', 'string', 'max:50', 'unique:doctors,doctor_code'],
            'name' => ['required', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'clinic_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        DB::transaction(function () use ($data) {
            $doctor = Doctor::create($data);

            ActivityLogger::log(
                action: 'created',
                module: 'Doctor Management',
                description: 'New doctor added: ' . $doctor->name,
                newValues: $doctor->only($this->auditFields())
            );
        });

        return redirect()
            ->route('doctors.index')
            ->with('success', 'Doctor added successfully.');
    }

    // Display the edit form.
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);

        return view('doctors.edit', compact('doctor'));
    }

    // Update an existing doctor.
    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $data = $request->validate([
            'doctor_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('doctors', 'doctor_code')->ignore($doctor->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'clinic_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($doctor, $data) {
            $oldValues = $doctor->only($this->auditFields());

            $doctor->update($data);

            $newValues = $doctor->fresh()->only($this->auditFields());

            ActivityLogger::log(
                action: 'updated',
                module: 'Doctor Management',
                description: 'Doctor updated: ' . $doctor->name,
                oldValues: $oldValues,
                newValues: $newValues
            );
        });

        return redirect()
            ->route('doctors.index')
            ->with('success', 'Doctor updated successfully.');
    }

    // Delete a doctor using soft delete.
    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);

        DB::transaction(function () use ($doctor) {
            $oldValues = $doctor->only($this->auditFields());

            $doctorName = $doctor->name;

            $doctor->delete();

            ActivityLogger::log(
                action: 'deleted',
                module: 'Doctor Management',
                description: 'Doctor soft deleted: ' . $doctorName,
                oldValues: $oldValues
            );
        });

        return redirect()
            ->route('doctors.index')
            ->with('success', 'Doctor deleted successfully.');
    }
}
