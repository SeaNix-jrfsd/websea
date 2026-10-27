<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Quote;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class MoreQuotesSeeder extends Seeder
{
    public function run(): void
    {
        // [body, tone, author]  (author 'WEBSEA' = original)
        $library = [
            'psychology' => [
                ['Noticing a feeling is not the same as obeying it.', 'grounding'],
                ['You can be a work in progress and still be worth your own kindness.', 'grounding'],
                ['Small, steady habits are quieter than motivation and far more reliable.', 'grounding'],
                ['Calm is not the absence of problems. It is the practice of meeting them one breath at a time.', 'grounding'],
                ['What you keep avoiding usually has something to teach you.', 'reflective'],
                ['Ask not only what you feel, but what the feeling is trying to protect.', 'reflective'],
                ['The people who shaped you did not finish shaping you. You are allowed to continue.', 'reflective'],
                ['If the same pattern keeps returning, it may be asking to be understood, not just survived.', 'challenging'],
            ],
            'motivation' => [
                ['Begin where you are, with what you have. That is always enough to start.', 'grounding'],
                ['A small step taken today outweighs a perfect plan kept for later.', 'grounding'],
                ['Progress rarely announces itself. Keep showing up anyway.', 'grounding'],
                ['You do not have to feel ready. You only have to begin.', 'grounding'],
                ['A journey of a thousand miles begins with a single step.', 'grounding', 'Lao Tzu'],
                ['Think of one thing you would regret not trying. Then ask what is really stopping you.', 'reflective'],
                ['Consistency is a quiet form of self-respect.', 'reflective'],
                ['The version of you that you admire is built from ordinary days.', 'reflective'],
                ['Waiting for the right moment is often just fear with good manners.', 'challenging'],
            ],
            'philosophy' => [
                ['You cannot control the weather, only whether you carry an umbrella.', 'grounding'],
                ['Not everything needs an answer today. Some questions are meant to be lived with.', 'grounding'],
                ['Clarity often arrives after rest, not before it.', 'grounding'],
                ['Doubt, handled kindly, is the beginning of wisdom.', 'grounding'],
                ['What would you choose if no one were watching?', 'reflective'],
                ['A good question can do more for you than a quick answer.', 'reflective'],
                ['We rarely change our minds by being told. We change them by noticing.', 'reflective'],
                ['If your values never cost you anything, they may not be values yet.', 'challenging'],
            ],
            'peace' => [
                ['Let the day be as it is. Your only task is to meet it honestly.', 'grounding'],
                ['Breathe out slowly. Whatever is next can wait one moment.', 'grounding'],
                ['You are allowed to put something down without having solved it.', 'grounding'],
                ['Quiet is not empty. It is where thoughts settle.', 'grounding'],
                ['Where in your life are you rushing something that wants to be slow?', 'reflective'],
                ['What would you let go of if you trusted you would be okay?', 'reflective'],
                ['We suffer more often in imagination than in reality.', 'reflective', 'Seneca'],
                ['Peace is not what you find when everything is fixed. It is what you practise while it is not.', 'challenging'],
            ],
            'love' => [
                ['Be gentle with the people who love you imperfectly. They are learning too.', 'grounding'],
                ['Kindness costs little and is remembered for a long time.', 'grounding'],
                ['You are not too much, and you are not too little. You are someone worth knowing.', 'grounding'],
                ['Love often looks like showing up on an ordinary day.', 'grounding'],
                ['Who needs to hear something kind from you today?', 'reflective'],
                ['Love grows less from grand gestures than from attention paid again and again.', 'reflective'],
                ['How do you want to be remembered by the people closest to you?', 'reflective'],
                ['Loving someone includes telling them the truth, gently.', 'challenging'],
            ],
        ];

        $hasOriginal = Schema::hasColumn('quotes', 'is_original');
        $added = 0;
        $skipped = 0;

        foreach ($library as $slug => $quotes) {
            $category = Category::where('slug', $slug)->first();

            if (! $category) {
                $this->command->warn("MoreQuotesSeeder: category '{$slug}' not found, skipped " . count($quotes) . ' quotes.');
                $skipped += count($quotes);
                continue;
            }

            foreach ($quotes as $q) {
                $author = $q[2] ?? 'WEBSEA';

                $values = [
                    'category_id' => $category->id,
                    'author' => $author,
                    'tone' => $q[1],
                    'is_active' => true,
                ];

                if ($hasOriginal) {
                    $values['is_original'] = $author === 'WEBSEA';
                }

                Quote::updateOrCreate(['body' => $q[0]], $values);
                $added++;
            }
        }

        $this->command->info("MoreQuotesSeeder: seeded {$added} quotes" . ($skipped ? " ({$skipped} skipped)." : '.'));
    }
}
