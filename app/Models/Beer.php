<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Beer extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'name',
        'average_rating',
        'alc_percent',
        'country',
        'type',
        'pitching_type',
        'image_path',
    ];

    public $timestamps = false;

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
