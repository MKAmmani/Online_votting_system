<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Create Departments table
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('department_name', 50)->unique();
            $table->timestamps();
        });

        // Create Voters table
        Schema::create('voters', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 20)->unique();
            $table->string('phone_number', 15);
            $table->unsignedBigInteger('department_id')->nullable();
            $table->boolean('is_voted')->default(false);
            $table->timestamps();

            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
        });

        // Create Candidates table
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->unsignedBigInteger('department_id')->nullable();
            $table->string('position', 50)->nullable();
            $table->timestamps();

            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
        });

        // Create Votes table
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('voter_id');
            $table->unsignedBigInteger('candidate_id');
            $table->timestamp('vote_timestamp')->useCurrent();
            $table->timestamps();

            $table->foreign('voter_id')->references('id')->on('voters')->onDelete('cascade');
            $table->foreign('candidate_id')->references('id')->on('candidates')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
        Schema::dropIfExists('candidates');
        Schema::dropIfExists('voters');
        Schema::dropIfExists('departments');
    }
};