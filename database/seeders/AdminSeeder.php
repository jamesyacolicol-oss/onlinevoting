<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $code = 'admin29252647';

        $admin = DB::table('users')
            ->where(function ($query) use ($code) {
                $query
                    ->where('code', $code)
                    ->orWhere('email', 'admin@school.local')
                    ->orWhere(function ($q) {
                        $q->where('role', 'admin')
                          ->where('student_id', 'admin');
                    });
            })
            ->first();

        $data = [
            'name' => 'System Administrator',
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'student_id' => 'admin',
            'email' => 'admin@school.local',
            'department' => 'BSIT',
            'code' => $code,
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make($code),
            'updated_at' => now(),
        ];

        if ($admin) {

            DB::table('users')
                ->where('id', $admin->id)
                ->update($data);

        } else {

            $data['created_at'] = now();

            DB::table('users')
                ->insert($data);
        }

        $admin = DB::table('users')
            ->where('code', $code)
            ->first();

        echo PHP_EOL;
        echo "============================================" . PHP_EOL;
        echo " ADMIN ACCOUNT READY" . PHP_EOL;
        echo "============================================" . PHP_EOL;
        echo "ID:       " . ($admin->id ?? 'N/A') . PHP_EOL;
        echo "Code:     " . $code . PHP_EOL;
        echo "Password: " . $code . PHP_EOL;
        echo "Role:     " . ($admin->role ?? 'N/A') . PHP_EOL;
        echo "Status:   " . ($admin->status ?? 'N/A') . PHP_EOL;
        echo "Email:    " . ($admin->email ?? 'N/A') . PHP_EOL;
        echo "============================================" . PHP_EOL;
    }
}
