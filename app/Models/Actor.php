<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actor extends Model
{
    protected $fillable = [
        'tmdb_id',
        'name',
        'surname',
        'birthdate',
        'url_profile'
    ];

    public function movies()
    {
        return $this->belongsToMany(Movie::class)
                    ->withPivot('character')
                    ->withTimestamps();
    }
}
