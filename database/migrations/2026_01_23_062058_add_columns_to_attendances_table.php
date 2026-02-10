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
        Schema::table('attendances', function (Blueprint $table) {

            if (!Schema::hasColumn('attendances', 'activity_session_id')) {
                $table->foreignId('activity_session_id')
                    ->nullable()
                    ->after('student_id')
                    ->constrained()
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('attendances', 'check_in_time')) {
                $table->time('check_in_time')
                    ->nullable()
                    ->after('date');
            }

            if (!Schema::hasColumn('attendances', 'check_out_time')) {
                $table->time('check_out_time')
                    ->nullable()
                    ->after('check_in_time');
            }

            // ❗ STATUS SUDAH ADA → JANGAN DITAMBAH
            // Kalau mau ubah enum → pakai change()
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            //
        });
    }
};
