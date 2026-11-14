<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\RedirectResponse;

class QuoteController extends Controller
{
    public function save(Quote $quote): RedirectResponse
    {
        auth()->user()->savedQuotes()->syncWithoutDetaching([$quote->id]);

        return back()->with('success', 'Quote saved.');
    }

    public function destroy(Quote $quote): RedirectResponse
    {
        auth()->user()->savedQuotes()->detach($quote->id);

        return back()->with('success', 'Quote removed from saved quotes.');
    }
}
