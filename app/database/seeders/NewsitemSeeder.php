<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Newsitem;
use App\Models\Newsletter;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsitemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsletter = Newsletter::first();
        $writer = User::first();
        $category = Category::first();

        if (!$newsletter || !$writer || !$category) {
            $this->command->error('Zorg dat er minstens 1 newsletter, user en category bestaat.');
            return;
        }

        $newsItem = Newsitem::create([
            'newsletters_id' => $newsletter->id,
            'writers_id' => $writer->id,
            'categories_id' => $category->id,
            'status' => 'DRAFT',
            'title' => 'Eerste nieuwsitem',
            'image_url' => null,
            'image_alt' => 'Afbeelding omschrijving',
            'admin_comment' => null,
        ]);

        // Voeg secties toe
        $sections = [
            'Dit is de eerste paragraaf van het nieuwsitem. Hierin staat een inleiding over het onderwerp.',
            'De tweede paragraaf bevat meer details en uitleg over de situatie.',
            'Tot slot volgt een conclusie en eventueel een oproep tot actie.'
        ];

        foreach ($sections as $index => $text) {
            Section::create([
                'newsitems_id' => $newsItem->id,
                'order' => $index + 1,
                'text' => $text,
            ]);
        }
    }
}
