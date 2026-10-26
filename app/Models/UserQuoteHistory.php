<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserQuoteHistory extends Model
{
    protected $table = 'user_quote_history';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'quote_id',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];
}
