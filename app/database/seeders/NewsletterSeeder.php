<?php

namespace Database\Seeders;

use App\Models\Newsletter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsletterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Newsletter::create([
            'status' => 'DRAFT',
            'send_at' => now()->addDays(3),
        ]);

        Newsletter::create([
            'status' => 'READY',
            'send_at' => now()->addDays(7),
        ]);

        Newsletter::create([
            'status' => 'DECLINED',
            'send_at' => now()->addDays(7),
        ]);
    }
}
