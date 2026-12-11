<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Give every existing patient a simple sequential code
    // (PAT-001, PAT-002, ...) in the order they were created.
    // New patients get the next number automatically.
    public function up(): void
    {
        $patientIds = DB::table('patients')->orderBy('id')->pluck('id');

        $number = 0;

        foreach ($patientIds as $patientId) {
            $number++;

            DB::table('patients')
                ->where('id', $patientId)
                ->update([
                    'patient_code' => 'PAT-' . str_pad($number, 3, '0', STR_PAD_LEFT),
                ]);
        }
    }

    public function down(): void
    {
        // The previous random codes cannot be restored.
    }
};
