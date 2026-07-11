<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('users')->where('email', 'admin@toko-krimotor.test')->delete();

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@toko-krimotor.test'],
            [
                'name' => 'Admin Toko Krimotor',
                'username' => 'admin',
                'email' => 'admin@toko-krimotor.test',
                'password' => Hash::make('password'),
                'remember_token' => null,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
