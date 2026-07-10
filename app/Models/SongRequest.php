<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SongRequest extends Model
{
    protected $fillable = [
        'name',
        'song_title',
        'artist',
        'message',
        'status',
    ];
}
