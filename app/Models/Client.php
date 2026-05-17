<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes;

    protected $table = 'client';

    protected $fillable = [
        'nom',
        'email',
        'password',
        'ville',
        'telephone'
    ];

    protected $hidden = [
        'password',
    ];
}