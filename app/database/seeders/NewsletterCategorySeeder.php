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
        $newsletter = Newsletter::first();
        $categories = Category::all();

        if ($newsletter && $categories) {
            $newsletter->categories()->sync($categories->pluck('id')->toArray());
        }
    }
}
