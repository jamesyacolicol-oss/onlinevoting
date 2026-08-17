<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Matches the existing `elections` table in online_voting DB.
     */
    public function up(): void
    {
        Schema::create('elections', function (Blueprint $table) {
            $table->id('election_id');
            $table->string('election_name');
            $table->string('school_year');
            $table->enum('status', ['active', 'upcoming', 'closed'])->default('upcoming');
            $table->dateTime('start_at')->nullable(); // voting starts (calendar event)
            $table->dateTime('end_at')->nullable();   // voting deadline
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('elections');
    }
};

