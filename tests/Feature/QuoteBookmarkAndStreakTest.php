<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Quote;
use App\Models\TaskCompletion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuoteBookmarkAndStreakTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_save_and_remove_a_quote(): void
    {
        $user = User::factory()->create();
        $quote = $this->createQuote();

        $this->actingAs($user)
            ->post(route('quotes.save', $quote))
            ->assertRedirect();

        $this->assertDatabaseHas('saved_quotes', [
            'user_id' => $user->id,
            'quote_id' => $quote->id,
        ]);

        $this->actingAs($user)
            ->delete(route('quotes.destroy', $quote))
            ->assertRedirect();

        $this->assertDatabaseMissing('saved_quotes', [
            'user_id' => $user->id,
            'quote_id' => $quote->id,
        ]);
    }

    public function test_home_shows_the_correct_bookmark_state(): void
    {
        $user = User::factory()->create();
        $quote = $this->createQuote();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Save quote');

        $user->savedQuotes()->attach($quote);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Remove saved quote')
            ->assertSee('fill="currentColor"', false);
    }

    public function test_tasks_page_shows_a_streak_ending_today_or_yesterday(): void
    {
        $this->travelTo(now()->setTime(12, 0));

        $user = User::factory()->create();
        $task = $user->tasks()->create(['title' => 'A daily task']);

        foreach ([0, 1, 2, 4] as $daysAgo) {
            TaskCompletion::create([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'completed_on' => now()->subDays($daysAgo)->toDateString(),
            ]);
        }

        $this->actingAs($user)
            ->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('🔥 3 day streak');

        $this->travelTo(now()->addDay());

        $this->actingAs($user)
            ->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('🔥 3 day streak');
    }

    private function createQuote(): Quote
    {
        $category = Category::create([
            'name' => 'Test',
            'slug' => 'test',
        ]);

        return Quote::create([
            'body' => 'A thought worth saving.',
            'category_id' => $category->id,
        ]);
    }
}
