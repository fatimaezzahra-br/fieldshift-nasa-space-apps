<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Parcelle extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'Parcelle';

    protected $fillable = [
        'nom',
        'superficie',
        'culture',
        'type_sol',
    ];
}