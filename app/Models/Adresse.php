<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Adresse extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'adresse';

    protected $fillable = [
        'entreprise_id',
        'rue',
        'quartier',
        'ville',
        'code_postal',
        'complement',
        'latitude',
        'longitude'
    ];

    /**
     * Relation avec l'entreprise
     */
    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}