<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        DB::insert("
            INSERT INTO users (name,email,password,role,created_at,updated_at)
            VALUES (?,?,?,?,?,?)
        ",[
            'Super Admin',
            'superadmin@test.com',
            Hash::make('password'),
            'superadmin',
            now(),
            now()
        ]);
    }
}