<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Matches the existing `voters` registry table in online_voting DB.
     */
    public function up(): void
    {
        Schema::create('voters', function (Blueprint $table) {
            $table->id('voter_id');
            $table->string('department', 100)->default('BSIT');
            $table->string('student_id', 50)->unique();
            $table->string('code', 50)->nullable();
            $table->enum('status', ['pending', 'done', 'voted'])->default('pending');
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voters');
    }
};

