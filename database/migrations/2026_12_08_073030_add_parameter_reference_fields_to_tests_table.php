<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->string('parameter')->nullable();
            $table->string('unit', 100)->nullable();
            $table->string('nr_male', 100)->nullable();
            $table->string('nr_female', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->dropColumn([
                'parameter',
                'unit',
                'nr_male',
                'nr_female',
            ]);
        });
    }
};
