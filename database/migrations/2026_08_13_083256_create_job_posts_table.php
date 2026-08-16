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
        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->enum('job_type', ['full_time', 'part_time']);
            $table->enum('work_mode', ['indoor', 'remote']);
            $table->string('location')->nullable();
            $table->integer('min_experience');
            $table->integer('max_experience');
            $table->float('min_salary');
            $table->float('max_salary');
            $table->string('currency');
            $table->foreignId('employer_profile_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_posts');
    }
};
