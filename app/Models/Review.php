<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'reviews';
    protected $primaryKey = 'UniqueID';
    public $timestamps = false;

    protected $fillable = [
        'game_id',
        'user_id',
        'rating',
        'comment_text',
        'created_at'
    ];

    // Связь с автором комментария
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'UniqueID');
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id', 'UniqueID');
    }
}