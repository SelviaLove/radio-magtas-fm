<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'day',
        'title',
        'host',
        'start_time',
        'end_time',
        'description',
        'is_on_air',
    ];

    protected $casts = [
        'is_on_air' => 'boolean',
    ];
}
