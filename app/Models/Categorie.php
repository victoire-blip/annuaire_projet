<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $table = 'categorie';

    protected $fillable = [
        'nom',
        'description',
        'icone',
        'couleur',
        'ordre_affichage',
        'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
        'ordre_affichage' => 'integer'
    ];

    /**
     * Relation avec les entreprises
     * Une catégorie peut avoir plusieurs entreprises
     */
    public function entreprises()
    {
        return $this->hasMany(Entreprise::class);
    }
}