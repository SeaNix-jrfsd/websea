<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Quote;
use Illuminate\Database\Seeder;

class QuoteSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $quotes = [
            // ---- PSYCHOLOGY ----
            [
                'category_slug' => 'psychology',
                'body' => 'You are not your first reaction. You are what you do with it.',
                'author' => 'WEBSEA',
                'tone' => 'reflective',
                'is_original' => true,
            ],
            [
                'category_slug' => 'psychology',
                'body' => 'The stories you tell about yourself become the person you are.',
                'author' => 'WEBSEA',
                'tone' => 'reflective',
                'is_original' => true,
            ],
            [
                'category_slug' => 'psychology',
                'body' => 'Attention is the rarest and purest form of generosity.',
                'author' => 'Simone Weil',
                'source' => 'Letter to Joë Bousquet, 1942',
                'tone' => 'grounding',
                'is_original' => false,
            ],

            // ---- MOTIVATION ----
            [
                'category_slug' => 'motivation',
                'body' => 'You don\'t need to understand the entire journey before taking the next step.',
                'author' => 'WEBSEA',
                'tone' => 'grounding',
                'is_original' => true,
            ],
            [
                'category_slug' => 'motivation',
                'body' => 'Discipline is choosing between what you want now and what you want most.',
                'author' => 'WEBSEA',
                'tone' => 'reflective',
                'is_original' => true,
            ],
            [
                'category_slug' => 'motivation',
                'body' => 'We are what we repeatedly do. Excellence, then, is not an act, but a habit.',
                'author' => 'Will Durant',
                'source' => 'The Story of Philosophy, 1926 (paraphrasing Aristotle)',
                'tone' => 'grounding',
                'is_original' => false,
            ],

            // ---- PHILOSOPHY ----
            [
                'category_slug' => 'philosophy',
                'body' => 'You could leave life right now. Let that determine what you do and say and think.',
                'author' => 'Marcus Aurelius',
                'source' => 'Meditations, Book II',
                'tone' => 'challenging',
                'is_original' => false,
            ],
            [
                'category_slug' => 'philosophy',
                'body' => 'The unexamined life is not worth living.',
                'author' => 'Socrates',
                'source' => 'Plato\'s Apology, 38a',
                'tone' => 'reflective',
                'is_original' => false,
            ],
            [
                'category_slug' => 'philosophy',
                'body' => 'Meaning is not found. It is made.',
                'author' => 'WEBSEA',
                'tone' => 'reflective',
                'is_original' => true,
            ],

            // ---- PEACE ----
            [
                'category_slug' => 'peace',
                'body' => 'Rest is not the opposite of progress. Sometimes it is what makes progress possible.',
                'author' => 'WEBSEA',
                'tone' => 'grounding',
                'is_original' => true,
            ],
            [
                'category_slug' => 'peace',
                'body' => 'You have power over your mind — not outside events. Realize this, and you will find strength.',
                'author' => 'Marcus Aurelius',
                'source' => 'Meditations',
                'tone' => 'grounding',
                'is_original' => false,
            ],
            [
                'category_slug' => 'peace',
                'body' => 'Silence is not the absence of sound. It is the presence of attention.',
                'author' => 'WEBSEA',
                'tone' => 'reflective',
                'is_original' => true,
            ],

            // ---- LOVE ----
            [
                'category_slug' => 'love',
                'body' => 'Being deeply loved by someone gives you strength, while loving someone deeply gives you courage.',
                'author' => 'Lao Tzu',
                'tone' => 'grounding',
                'is_original' => false,
            ],
            [
                'category_slug' => 'love',
                'body' => 'Love is not a feeling you fall into. It is a practice you return to.',
                'author' => 'WEBSEA',
                'tone' => 'reflective',
                'is_original' => true,
            ],
        ];

        foreach ($quotes as $data) {
            $categoryId = $categories[$data['category_slug']] ?? null;

            if (! $categoryId) {
                continue;
            }

            Quote::updateOrCreate(
                [
                    'body' => $data['body'],
                    'author' => $data['author'],
                ],
                [
                    'category_id' => $categoryId,
                    'title' => $data['title'] ?? null,
                    'source' => $data['source'] ?? null,
                    'tone' => $data['tone'],
                    'is_original' => $data['is_original'],
                    'is_active' => true,
                ]
            );
        }
    }
}
