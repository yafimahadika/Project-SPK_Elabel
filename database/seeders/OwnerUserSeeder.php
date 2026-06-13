<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OwnerUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['username' => 'owner'],
            [
                'name' => 'Owner',
                'role' => 'owner',
                'password' => Hash::make('owner123'),
                'updated_at' => now(),
                'created_at' => now(),
            ],
        );
    }
}
