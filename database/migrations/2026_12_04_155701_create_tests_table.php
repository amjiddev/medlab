
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tests', function (Blueprint $table) {
            $table->id();

            $table->string('test_code')->unique();
            $table->string('name');
            $table->string('category')->nullable();
            $table->text('description')->nullable();

            $table->decimal('default_price', 10, 2)->default(0);
            $table->string('processing_time')->nullable();
            $table->text('instructions')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};
