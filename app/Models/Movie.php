<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'tmdb_id',
        'title',
        'synopsis',
        'release_date',
        'url_poster',
    ];

    public function actors()
    {
        return $this->belongsToMany(Actor::class)
                    ->withPivot('character')
                    ->withTimestamps();
    }
}
