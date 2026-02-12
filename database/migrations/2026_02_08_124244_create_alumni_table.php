<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('nisn')->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->date('birth');
            $table->string('address');
            $table->year('graduation_year');
            $table->string('major')->nullable();
            $table->string('phone')->nullable();

            $table->enum('status', ['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja'])->nullable();
            $table->string('company_name')->nullable();
            $table->string('job_position')->nullable();
            $table->string('university_name')->nullable();
            $table->string('university_major')->nullable();

            $table->boolean('is_registered')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
