<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Engagement extends Model
{
    use HasFactory;

    protected $table = 'engagement';

    protected $fillable = [
        'entreprise_id',
        'client_id',
        'session_id',
        'type_action',
        'score',
        'created_at',
        'updated_at'
    ];

    /**
     * Indique si les timestamps sont gérés automatiquement
     * (même si on a updated_at, on laisse true par défaut)
     */
    public $timestamps = true;

    /**
     * Les types d'actions possibles
     */
    public const TYPES_ACTION = [
        'clic_appel',
        'clic_itineraire',
        'clic_partage',
        'clic_favori',
        'vue_detail',
        'signalement'
    ];

    /**
     * Relation avec l'entreprise
     */
    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    /**
     * Relation avec le client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}