<?php

namespace Database\Seeders;

use App\Models\Link;
use App\Models\Newsitem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewsitemLinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsitems = Newsitem::take(3)->get();
        $links = Link::take(3)->get();

        foreach ($newsitems as $index => $newsitem) {
            $link = $links[$index] ?? null;

            if ($link) {
                $newsitem->links()->attach($link->id);
            }
        }

    }
}
