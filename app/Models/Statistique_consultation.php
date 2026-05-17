<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'notification';

    protected $fillable = [
        'client_id',
        'administrateur_id',
        'type',
        'titre',
        'message',
        'lue',
        'lien'
    ];

    protected $casts = [
        'lue' => 'boolean'
    ];

    /**
     * Relation avec le client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Relation avec l'administrateur
     */
    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class);
    }
}