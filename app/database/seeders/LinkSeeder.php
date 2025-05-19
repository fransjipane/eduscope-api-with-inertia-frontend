<?php

namespace Database\Seeders;

use App\Models\Link;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Link::create(['url' => 'https://example.com', 'text' => 'Example']);
        Link::create(['url' => 'https://news.com', 'text' => 'News']);
    }
}
