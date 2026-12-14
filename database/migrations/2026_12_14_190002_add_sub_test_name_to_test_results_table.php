<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Marks a saved result as belonging to a sub-test of the parent
    // test. Null means the result is a main (parent) parameter.
    public function up(): void
    {
        Schema::table('test_results', function (Blueprint $table) {
            $table->string('sub_test_name')->nullable()->after('parameter_name');
        });
    }

    public function down(): void
    {
        Schema::table('test_results', function (Blueprint $table) {
            $table->dropColumn('sub_test_name');
        });
    }
};
