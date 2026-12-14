<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Sub-tests belong to one parent test (e.g. Urine Complete
    // Examination -> Physical Examination, Microscopic Examination).
    // They have no price or processing time of their own.
    public function up(): void
    {
        Schema::create('sub_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')
                ->constrained('tests')
                ->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_tests');
    }
};
