<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('curriculum_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_id')->constrained('curriculums')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->unsignedTinyInteger('grade_level')->nullable();
            $table->enum('semester', ['1', '2', 'ganjil', 'genap'])->nullable();
            $table->integer('hours_per_week')->nullable();
            $table->integer('semester_credit')->nullable();
            $table->boolean('is_compulsory')->default(true);
            $table->text('notes')->nullable();
            $table->unique(['curriculum_id', 'subject_id', 'grade_level', 'semester'], 'curr_subj_unique');
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('curriculum_subject');
    }
};
