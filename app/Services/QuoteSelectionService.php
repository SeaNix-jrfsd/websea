<?php

namespace App\Services;

use App\Models\Quote;
use App\Models\User;

class QuoteSelectionService
{
    /**
     * Pick a quote for a user and a given slot.
     *
     * @param  User   $user
     * @param  string $slot  'morning' or 'evening'
     * @return Quote|null
     */
    public function pickFor(User $user, string $slot): ?Quote
    {
        $targetTone = $slot === 'morning' ? 'grounding' : 'reflective';

        $categoryIds = $user->categories()->pluck('categories.id')->all();

        // Recently sent quotes to avoid (last 30 days)
        $recentQuoteIds = $user->quoteHistory()
            ->where('sent_at', '>=', now()->subDays(30))
            ->pluck('quote_id')
            ->all();

        $query = Quote::query()
            ->where('is_active', true)
            ->where('tone', $targetTone)
            ->whereNotIn('id', $recentQuoteIds);

        // Filter by preferred categories if any are set
        if (!empty($categoryIds)) {
            $query->whereIn('category_id', $categoryIds);
        }

        $quote = (clone $query)->inRandomOrder()->first();

        // Fallback 1: any active quote of the right tone
        if (!$quote) {
            $quote = Quote::where('is_active', true)
                ->where('tone', $targetTone)
                ->whereNotIn('id', $recentQuoteIds)
                ->inRandomOrder()
                ->first();
        }

        // Fallback 2: any active quote at all
        if (!$quote) {
            $quote = Quote::where('is_active', true)
                ->inRandomOrder()
                ->first();
        }

        return $quote;
    }
}
