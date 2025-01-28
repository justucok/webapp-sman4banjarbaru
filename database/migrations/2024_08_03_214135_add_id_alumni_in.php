<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Only add the column if it doesn't exist
            if (!Schema::hasColumn('users', 'alumni_id')) {
                $table->unsignedBigInteger('alumni_id')->nullable()->after('name');
            }

            // Add the foreign key constraint
            $table->foreign('alumni_id')
                  ->references('id')
                  ->on('alumni')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['alumni_id']);
            $table->dropColumn('alumni_id');
        });
    }
};
