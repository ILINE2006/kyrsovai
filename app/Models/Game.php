<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $primaryKey = 'UniqueID';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'genres',
        'developer',
        'publisher',
        'release_date',
        'description',
        'is_carousel',
        'cover_image',
        'banner_image',
        'is_new',
        'calendar_season',
    ];

    protected $casts = [
        'genres' => 'array',
    ];

    public function gallery()
    {
        return $this->hasMany(Gallery::class, 'game_id', 'UniqueID');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'game_id', 'UniqueID')
                    ->orderBy('UniqueID', 'desc');
    }
}