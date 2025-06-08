<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Newsletter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsletterCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsletters = Newsletter::all();
        $categories = Category::all();

        if ($newsletters->count() && $categories->count()) {
            foreach ($newsletters as $newsletter) {
                $randomCategories = $categories->random(rand(1, $categories->count()))->pluck('id')->toArray();
                $newsletter->categories()->sync($randomCategories);
            }
        }
    }
}
