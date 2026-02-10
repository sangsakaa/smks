<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jurusan
        Schema::create('majors', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // contoh: TKJ, RPL, AKL
            $table->timestamps();
        });

        // Kelas (X, XI, XII)
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // contoh: X, XI, XII
            $table->foreignId('major_id')->constrained('majors')->cascadeOnDelete();
            $table->timestamps();
        });

        // Periode semester (Ganjil / Genap)
        Schema::create('periods', function (Blueprint $table) {
            $table->id();
            $table->string('semester'); // Ganjil / Genap
            $table->year('academic_year'); // contoh: 2025
            $table->timestamps();
        });

        // Mata Pelajaran
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->timestamps();
        });

        // Jadwal Pelajaran
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('period_id')->constrained('periods')->cascadeOnDelete();
            $table->string('day'); // contoh: Senin
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
        });

        // Jenis Pelanggaran
        Schema::create('violation_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // contoh: Terlambat, Tidak memakai seragam
            $table->integer('score_weight'); // bobot skor pelanggaran
            $table->timestamps();
        });

        // Siswa (opsional jika belum ada)
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nis')->unique();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->timestamps();
        });

        // Presensi Harian per Mapel
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->date('date');
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpa'])->default('hadir');
            $table->timestamps();
        });

        // Pencatatan Pelanggaran
        Schema::create('violations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('violation_type_id')->constrained('violation_types')->cascadeOnDelete();
            $table->foreignId('period_id')->constrained('periods')->cascadeOnDelete();
            $table->date('violation_date');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('violations');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('students');
        Schema::dropIfExists('violation_types');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('periods');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('majors');
    }
};
