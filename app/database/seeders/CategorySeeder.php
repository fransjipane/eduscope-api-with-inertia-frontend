<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'title' => 'Blogs',
                'weight' => 2,
                'created_at' => now()->format('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Podcasts',
                'weight' => 3,
                'created_at' => now()->format('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Evenementen',
                'weight' => 4,
                'created_at' => now()->format('Y-m-d H:i:s'),
            ],
        ]);
    }
}
