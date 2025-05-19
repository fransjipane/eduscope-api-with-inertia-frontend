<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscriberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('subscribers')->insert([
            ['email' => 'user1@example.com', 'created_at' => now(), 'updated_at' => null],
            ['email' => 'user2@example.com', 'created_at' => now(), 'updated_at' => null],
        ]);
    }
}
