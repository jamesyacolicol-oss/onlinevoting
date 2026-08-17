<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add calendar start/end (voting deadline) columns to the existing
     * `elections` table in the online_voting database.
     */
    public function up(): void
    {
        Schema::table('elections', function (Blueprint $table) {
            if (! Schema::hasColumn('elections', 'start_at')) {
                $table->dateTime('start_at')->nullable()->after('school_year');
            }
            if (! Schema::hasColumn('elections', 'end_at')) {
                $table->dateTime('end_at')->nullable()->after('start_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('elections', function (Blueprint $table) {
            if (Schema::hasColumn('elections', 'end_at')) {
                $table->dropColumn('end_at');
            }
            if (Schema::hasColumn('elections', 'start_at')) {
                $table->dropColumn('start_at');
            }
        });
    }
};
