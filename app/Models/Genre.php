<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $primaryKey = 'UniqueID';
    public $timestamps = false;

    public function games()
    {
        return $this->belongsToMany(Game::class, 'game_genres', 'genre_id', 'game_id', 'UniqueID', 'UniqueID');
    }
}