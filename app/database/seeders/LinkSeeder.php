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
        Link::create(['url' => 'https://odisee.be', 'text' => 'Odisee']);
        Link::create(['url' => 'https://spotify.com', 'text' => 'Spotify']);
        Link::create(['url' => 'https://odisee.be/eloict', 'text' => 'Elektronica-ICT']);
    }
}
