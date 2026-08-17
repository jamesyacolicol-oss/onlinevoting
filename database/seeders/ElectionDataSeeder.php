<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ElectionDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::statement('TRUNCATE TABLE `candidates`');
        DB::statement('TRUNCATE TABLE `positions`');
        DB::statement('TRUNCATE TABLE `elections`');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('elections')->insert([
            'election_id'   => 1,
            'election_name' => 'General Student Council Election',
            'school_year'   => '2026-2027',
            'status'        => 'active',
            'start_at'      => now(),
            'end_at'        => now()->addDays(7),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $positions = [
            ['position_id' => 1, 'position_name' => 'President', 'max_votes' => 1, 'position_order' => 1],
            ['position_id' => 2, 'position_name' => 'Vice President-Internal', 'max_votes' => 1, 'position_order' => 2],
            ['position_id' => 3, 'position_name' => 'Vice President-External', 'max_votes' => 1, 'position_order' => 3],
            ['position_id' => 4, 'position_name' => 'Secretary', 'max_votes' => 1, 'position_order' => 4],
            ['position_id' => 5, 'position_name' => 'Treasurer', 'max_votes' => 1, 'position_order' => 5],
            ['position_id' => 6, 'position_name' => 'Auditor', 'max_votes' => 1, 'position_order' => 6],
            ['position_id' => 7, 'position_name' => 'Public Relation Officer (PRO)', 'max_votes' => 1, 'position_order' => 7],
            ['position_id' => 8, 'position_name' => 'Peace Officer', 'max_votes' => 2, 'position_order' => 8],
            ['position_id' => 9, 'position_name' => 'Business Manager', 'max_votes' => 1, 'position_order' => 9],
            ['position_id' => 10, 'position_name' => '1st Year Representative', 'max_votes' => 1, 'position_order' => 10],
            ['position_id' => 11, 'position_name' => '2nd Year Representative', 'max_votes' => 1, 'position_order' => 11],
            ['position_id' => 12, 'position_name' => '3rd Year Representative', 'max_votes' => 1, 'position_order' => 12],
            ['position_id' => 13, 'position_name' => '4th Year Representative', 'max_votes' => 1, 'position_order' => 13],
        ];

        foreach ($positions as $pos) {
            DB::table('positions')->insert(array_merge($pos, ['created_at' => now(), 'updated_at' => now()]));
        }

        // Dynamic check para maiwasan ang column mismatch errors
        $columns = Schema::getColumnListing('candidates');
        $candidateData = [
            'election_id' => 1,
            'position_id' => 1,
            'created_at'  => now(),
            'updated_at'  => now(),
        ];

        $candidateMap = [
            'student_id'     => '2024-01-15954',
            'candidate_name' => 'Althea Mae I. Almedilla',
            'party_list'     => 'BYTE PARTYLIST',
            'partylist'      => 'BYTE PARTYLIST',
            'platform'       => "1. Launch profitable projects to raise funds for the student organization.\n2. Establish a transparent system for handling organizational funds responsibly.\n3. Build strategic alliances with external sponsors, vendors, and suppliers.",
            'status'         => 'approved',
        ];

        foreach ($candidateMap as $col => $val) {
            if (in_array($col, $columns)) {
                $candidateData[$col] = $val;
            }
        }

        DB::table('candidates')->insert($candidateData);
    }
}
