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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('job_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('cv')->nullable();
            $table->text('cover_letter')->nullable();

            $table->timestamp('applied_at')->useCurrent();

            $table->timestamps();

            $table->unique(['user_id', 'job_id']); // tidak bisa apply 2x
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
