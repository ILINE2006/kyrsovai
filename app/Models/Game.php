<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $primaryKey = 'UniqueID';
    public $timestamps = false; 
    protected $fillable = ['title', 'developer', 'publisher', 'release_date', 'description', 'is_carousel', 'cover_image', 'banner_image', 'is_new', 'calendar_season',];

    // Связываем игру с её галереей
    public function gallery()
    {
        return $this->hasMany(Gallery::class, 'game_id', 'UniqueID');
    }
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'game_genres', 'game_id', 'genre_id', 'UniqueID', 'UniqueID');
    }
    public function reviews()
    {
    return $this->hasMany(Review::class, 'game_id', 'UniqueID')
                ->orderBy('UniqueID', 'desc');
    }
}