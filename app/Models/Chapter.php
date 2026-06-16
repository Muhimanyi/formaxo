<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chapter extends Model
{
    use HasFactory;

    // Ajoute ces colonnes pour autoriser l'enregistrement en masse
    protected $fillable = [
        'formation_id',
        'title',
        'description',
        'order'
    ];

    /**
     * Relation inverse vers la formation
     */
    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }
}
