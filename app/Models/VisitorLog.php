<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    protected $fillable = [
        'ip_address',
        'country',
        'city',
        'user_agent',
        'page_url',
        'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];
}
