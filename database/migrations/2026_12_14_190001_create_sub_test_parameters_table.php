<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Parameters of one sub-test, same shape as test_parameters.
    public function up(): void
    {
        Schema::create('sub_test_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_test_id')
                ->constrained('sub_tests')
                ->cascadeOnDelete();
            $table->string('parameter');
            $table->string('unit', 100)->nullable();
            $table->string('nr_male', 100)->nullable();
            $table->string('nr_female', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_test_parameters');
    }
};
