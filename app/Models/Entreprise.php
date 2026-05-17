<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entreprise extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'entreprise';

    protected $fillable = [
        'nom_entreprise',
        'description',
        'telephone',
        'email',
        'site_web',
        'latitude',
        'longitude',
        'heure_ouverture',
        'heure_fermeture',
        'categorie_id'
    ];

    /**
     * Relation avec la catégorie (N-1)
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Relation avec l'adresse (1-1)
     */
    public function adresse()
    {
        return $this->hasOne(Adresse::class);
    }

    /**
     * Relation avec les avis (1-N)
     */
    public function avis()
    {
        return $this->hasMany(Avis::class);
    }

    /**
     * Relation avec les photos (1-N)
     */
    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    /**
     * Accesseur pour obtenir la note moyenne
     */
    public function getNoteMoyenneAttribute()
    {
        return round($this->avis()->avg('note') ?? 0, 1);
    }
}