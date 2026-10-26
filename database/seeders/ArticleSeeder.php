<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'slug' => 'why-one-good-thought-is-worth-rereading',
                'title' => 'Why one good thought is worth rereading',
                'topic' => 'Psychology', 'format' => 'Explainer', 'minutes' => 4, 'featured' => true,
                'at' => now()->subHours(2),
                'excerpt' => 'Repetition feels like wasted effort. It is how ideas move from understood to lived.',
                'body' => "We tend to treat a good idea like a meal: consume it once and move on. But a sentence that moved you on Monday is not the same sentence on Friday, because you are not the same reader.\n\nPsychologists describe a spacing effect: ideas revisited over days stick far better than ideas met once in a burst. The second meeting is where recognition turns into understanding.\n\nThis is the thinking behind a daily thought. It is not a feed to finish. It is one idea, given room to be noticed, doubted and tested against your day.",
            ],
            [
                'slug' => 'what-a-good-briefing-leaves-out',
                'title' => 'What a good briefing leaves out',
                'topic' => 'Business', 'format' => 'Briefing', 'minutes' => 3, 'featured' => false,
                'at' => now()->subDay(),
                'excerpt' => 'The skill is not collecting facts. It is deciding which few deserve your attention.',
                'body' => "A briefing is useful in proportion to what it removes. Anyone can list ten developments; the work is naming the two that change a decision.\n\nA good one answers three questions quickly: what happened, why it matters to you, and what would change the picture. Everything else is background you can open if you want it.\n\nWhen you are short on time, that restraint is the whole product.",
            ],
            [
                'slug' => 'attention-is-a-choice-you-make-daily',
                'title' => 'Attention is a choice you make daily',
                'topic' => 'Philosophy', 'format' => 'Analysis', 'minutes' => 5, 'featured' => false,
                'at' => now()->subDays(2),
                'excerpt' => 'What you attend to quietly becomes what you believe is important.',
                'body' => "Philosophers have long argued that attention shapes character. What you look at repeatedly becomes what you notice, and what you notice becomes what you value.\n\nThat makes attention less a resource to be optimised and more a form of choosing. Each time you decide what to read, you vote for the kind of mind you are building.\n\nThe practical question is small: of the things asking for you today, which would you still be glad you gave yourself to tomorrow?",
            ],
            [
                'slug' => 'rest-is-part-of-the-work',
                'title' => 'Rest is part of the work',
                'topic' => 'Lifestyle', 'format' => 'Opinion', 'minutes' => 3, 'featured' => false,
                'at' => now()->subDays(3),
                'excerpt' => 'We treat rest as a reward for progress. It is closer to a requirement for it.',
                'body' => "Most of us earn rest after the work is done, as if it were a prize. Evidence from sleep science and from athletes points the other way: the gains arrive during recovery.\n\nA mind that never pauses stops noticing. Ideas need quiet in order to connect.\n\nThe next time stopping feels like falling behind, consider that it might be the part of the plan that makes the rest work.",
            ],
        ];

        foreach ($items as $i) {
            Article::updateOrCreate(['slug' => $i['slug']], [
                'title' => $i['title'], 'topic' => $i['topic'], 'format' => $i['format'],
                'excerpt' => $i['excerpt'], 'body' => $i['body'], 'read_minutes' => $i['minutes'],
                'is_featured' => $i['featured'], 'published_at' => $i['at'],
            ]);
        }
    }
}
