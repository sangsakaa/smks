<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Rename hanya jika kolomnya memang ada
            if (Schema::hasColumn('schedules', 'class_id')) {
                $table->renameColumn('class_id', 'classroom_id');
            }
        });
    }


    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->renameColumn('class_id', 'classroom_id');
        });
    }
};
