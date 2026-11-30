<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';
    protected $primaryKey = 'UniqueID';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'message',
        'user_id',
        'created_at',
    ];
}