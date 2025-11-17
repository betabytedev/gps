<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           DB::table('employees')->insert([
            'name' => 'admin',
            'code' => 'ADMIN112',
            'email' => 'superadmin@gps.com',
            'mobile_number' => '1234567890',
             'role_id' => 1,
            'password' => Hash::make('password'),
            'status' => true,
        ]);
    }
}
