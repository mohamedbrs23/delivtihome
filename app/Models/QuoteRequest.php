<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_address',
        'to_address',
        'move_date',
        'firstname',
        'lastname',
        'phone',
        'email',
        'accept_terms',
        'description',
        'surface',
        'type_depart',
        'type_arrivee',
        'ascenseur_depart',
        'ascenseur_arrivee',
        'charge',
        'etages_depart',
        'etages_arrivee',
        'monte_depart',
        'monte_arrivee',
        'formule',
        'prix_estime',
    ];
}
