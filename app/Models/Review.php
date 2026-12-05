<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'beer_id',
        'user_id',
        'rating',
    ];

    public function beer(): belongsTo
    {
        return $this->belongsTo(Beer::class);
    }

    public function user(): belongsTo
    {
        return $this->belongsTo(User::class);
    }
}
