<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Photo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'photo';

    protected $fillable = [
        'entreprise_id',
        'url',
        'description'
    ];

    /**
     * Relation avec l'entreprise
     * Une photo appartient à une entreprise
     */
    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}