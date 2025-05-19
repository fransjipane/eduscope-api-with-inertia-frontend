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
        $newsitem = Newsitem::first();
        $link = Link::first();

        if ($newsitem && $link) {
            DB::table('newsitem_link')->insert([
                'newsitems_id' => $newsitem->id,
                'links_id' => $link->id,
            ]);
        }
    }
}
