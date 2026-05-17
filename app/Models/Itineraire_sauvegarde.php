<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItineraireSauvegarde extends Model
{
    use HasFactory;

    protected $table = 'itineraire_sauvegarde';

    protected $fillable = [
        'client_id',
        'entreprise_id',
        'point_depart_lat',
        'point_depart_lng',
        'mode_transport',
        'created_at'
    ];

    /**
     * Désactive les timestamps automatiques (updated_at)
     * car la table n'a que created_at
     */
    public $timestamps = false;

    /**
     * Les modes de transport possibles
     */
    public const MODES_TRANSPORT = [
        'voiture',
        'pied',
        'velo',
        'transport'
    ];

    /**
     * Relation avec le client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Relation avec l'entreprise
     */
    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}