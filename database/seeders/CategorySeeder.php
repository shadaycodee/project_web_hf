<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Embos',      'slug' => 'embos'],
            ['name' => 'Pisau Pond', 'slug' => 'pisau-pond'],
            ['name' => 'Pertinax',   'slug' => 'pertinax'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
}