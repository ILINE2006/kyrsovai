<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'gallery';
    protected $primaryKey = 'UniqueID';
    protected $fillable = [
        'game_id',
        'image_url',
    ];
    public $timestamps = false;
}