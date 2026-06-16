<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Client extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'whatsapp',
        'telegram_username',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }
    public function formations(): BelongsToMany
    {
        return $this->belongsToMany(Formation::class, 'client_formation');
    }
}
