<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueModification extends Model
{
    use HasFactory;

    protected $table = 'historique_modification';

    protected $fillable = [
        'entreprise_id',
        'administrateur_id',
        'champ_modifie',
        'ancienne_valeur',
        'nouvelle_valeur',
        'created_at'
    ];

    /**
     * Désactive les timestamps automatiques (updated_at)
     * car la table n'a que created_at
     */
    public $timestamps = false;

    /**
     * Relation avec l'entreprise
     */
    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    /**
     * Relation avec l'administrateur
     */
    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class);
    }
}