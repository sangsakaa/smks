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
        Schema::create('student_permissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('activity_session_id')->nullable()->constrained()->nullOnDelete();

            $table->date('date');
            $table->time('out_time')->nullable();      // jam keluar
            $table->time('back_time')->nullable();     // jam kembali

            $table->string('reason')->nullable();      // alasan izin
            $table->enum('status', ['out', 'back', 'done'])->default('out');

            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_permissions');
    }
};
