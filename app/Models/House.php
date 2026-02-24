<?php

namespace App\Models;

use App\Models\Concerns\FilterScopes;
use Illuminate\Database\Eloquent\Model;

class House extends Model
{
    use FilterScopes;

    protected $fillable = [
        'name',
        'price',
        'bedrooms',
        'bathrooms',
        'storeys',
        'garages',
    ];

    protected $casts = [
        'price' => 'integer',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'storeys' => 'integer',
        'garages' => 'integer',
    ];
}
