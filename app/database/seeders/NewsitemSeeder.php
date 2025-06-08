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
        $writer = User::first();
        $categories = Category::all();

        if (!$writer || $categories->count() < 3) {
            $this->command->error('Zorg dat er minstens 1 newsletter, 1 user en 3 categorieën (Blogs, Podcasts, Evenementen) bestaan.');
            return;
        }

        $sectionsByCategory = [
            'Blogs' => [
                "In deze blogpost bespreken we de nieuwste trends binnen ICT-onderwijs. Technologie verandert snel en het is belangrijk dat ook opleidingen blijven meebewegen. We kijken naar blended learning, microcredentials en AI in het klaslokaal.",
                "We spraken met enkele docenten en studenten over hun ervaringen met online tools zoals Moodle, Teams en zelfs ChatGPT. Hun inzichten helpen om het onderwijs beter af te stemmen op de praktijk.",
                "Tot slot geven we een vooruitblik naar toekomstige onderwijsvernieuwingen en hoe deze impact kunnen hebben op het curriculum van de opleiding Elektronica-ICT."
            ],
            'Podcasts' => [
                "In deze aflevering van onze podcast gaan we in gesprek met een oud-student die nu als embedded developer werkt bij een groot technologiebedrijf. Hij vertelt over zijn loopbaanpad, uitdagingen en successen.",
                "We behandelen ook hoe de opleiding hem voorbereid heeft op de job, welke vakken hem het meest geholpen hebben, en welke skills hij zelf moest bijleren in het werkveld.",
                "Luister zeker tot het einde, want daar deelt hij enkele praktische tips voor studenten die binnenkort afstuderen of stage gaan lopen."
            ],
            'Evenementen' => [
                "Op vrijdag 14 juni vindt onze jaarlijkse 'Tech Night' plaats, een avond vol demonstraties, pitches en netwerkmogelijkheden voor studenten en bedrijven uit de sector.",
                "Studententeams stellen hun eindprojecten voor aan een jury van experten. Vorig jaar won een groep met hun slimme fietsalarm gebaseerd op LoRa-technologie.",
                "Er zullen ook gastsprekers aanwezig zijn van bedrijven zoals IMEC en Cronos. Mis het niet en schrijf je vandaag nog in via de eventpagina!"
            ],
        ];
        $imagesByCategory = [
            'Blogs' => [
                'url' => 'pexels-goumbik-574071.jpg',
                'alt' => 'Developer achter zijn laptop',
            ],
            'Podcasts' => [
                'url' => 'pexels-seej-nguyen-249333-755416.jpg',
                'alt' => 'Microfoon en laptop in podcaststudio',
            ],
            'Evenementen' => [
                'url' => 'pexels-zhuhehuai-716276.jpg',
                'alt' => 'Technologie-evenement met publiek en spreker',
            ],
        ];

        foreach ($categories as $category) {
            $title = match ($category->title) {
                'Blogs' => 'Onderwijs en technologie: een blik op de toekomst',
                'Podcasts' => 'Van student tot embedded developer',
                'Evenementen' => 'Tech Night 2025: ontdek het programma',
                default => 'Nieuwsitem voor ' . $category->title,
            };

            $image = $imagesByCategory[$category->title] ?? [
                'url' => 'default.jpg',
                'alt' => 'Standaard afbeelding',
            ];

            $newsItem = Newsitem::create([
                'writer_id' => $writer->id,
                'category_id' => $category->id,
                'status' => 'READY',
                'title' => $title,
                'image_url' => $image['url'],
                'image_alt' => $image['alt'],
                'admin_comment' => null,
            ]);

            $sections = $sectionsByCategory[$category->title] ?? [];

            foreach ($sections as $index => $text) {
                Section::create([
                    'newsitem_id' => $newsItem->id,
                    'order' => $index + 1,
                    'text' => $text,
                ]);
            }
        }
    }
}
