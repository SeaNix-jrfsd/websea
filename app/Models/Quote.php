<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Quote extends Model
{
    protected $fillable = [
        'title',
        'body',
        'category_id',
        'author',
        'source',
        'tone',
        'is_original',
        'length',
        'is_active',
    ];

    protected $casts = [
        'is_original' => 'boolean',
        'is_active' => 'boolean',
        'length' => 'integer',
    ];

    /**
     * Auto-fill length from body whenever the body is set.
     */
    protected static function booted(): void
    {
        static::saving(function (Quote $quote) {
            if ($quote->body !== null) {
                $quote->length = mb_strlen($quote->body);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function usersWhoSaved(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_quotes')
            ->withTimestamps();
    }
}
