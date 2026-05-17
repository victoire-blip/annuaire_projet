<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Administrateur extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes;

    protected $table = 'administrateur';

    protected $fillable = [
        'nom',
        'email',
        'password',
        'niveau'
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'niveau' => 'string',
    ];
}