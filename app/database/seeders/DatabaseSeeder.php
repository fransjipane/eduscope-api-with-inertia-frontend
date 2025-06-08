<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'first_name' => 'Remco',
            'last_name' => 'Minner',
            'email' => 'remco@eduscope.be',
            'role' => 'admin',
            'password' => 'Eduscope123',
        ]);

        User::factory()->create([
            'first_name' => 'Ciara',
            'last_name' => 'Dumont',
            'email' => 'ciara@eduscope.be',
            'role' => 'writer',
            'password' => 'Eduscope123',
        ]);

        $this->call([
            CategorySeeder::class,
            NewsletterSeeder::class,
            NewsitemSeeder::class,
            LinkSeeder::class,
            NewsitemLinkSeeder::class,
            NewsletterCategorySeeder::class,
        ]);
    }
}
