
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_visit_test_id')
                ->constrained('patient_visit_tests')
                ->cascadeOnDelete();

            $table->string('parameter_name');
            $table->string('result_value')->nullable();
            $table->string('unit')->nullable();
            $table->string('reference_range')->nullable();
            $table->text('remarks')->nullable();

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('verified_at')->nullable();

            $table->string('result_status')->default('pending');

            // Private PDF report file path
            $table->string('pdf_path')->nullable();

            $table->timestamps();

            $table->index('result_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_results');
    }
};
