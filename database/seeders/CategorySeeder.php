<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Psychology',
                'slug' => 'psychology',
                'description' => 'Human behaviour, emotions, and how the mind works.',
            ],
            [
                'name' => 'Motivation',
                'slug' => 'motivation',
                'description' => 'Ambition, discipline, persistence, and execution.',
            ],
            [
                'name' => 'Philosophy',
                'slug' => 'philosophy',
                'description' => 'Life, existence, meaning, and perspective.',
            ],
            [
                'name' => 'Peace',
                'slug' => 'peace',
                'description' => 'Acceptance, patience, and emotional balance.',
            ],
            [
                'name' => 'Love',
                'slug' => 'love',
                'description' => 'Relationships, compassion, and understanding.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
