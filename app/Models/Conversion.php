<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversion extends Model
{
    protected $table = 'conversions';

    protected $fillable = [
        'integer',
        'roman',
        'count',
        'last_converted_at',
    ];

    protected $casts = [
        'last_converted_at' => 'datetime',
    ];
}
