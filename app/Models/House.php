<?php

namespace App\Models;

use App\Dtos\HouseFilterDto;
use App\Models\Traits\FilterScopes;
use Illuminate\Database\Eloquent\Builder;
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

    public function scopeApplyFilters(Builder $query, HouseFilterDto $filters): Builder
    {
        return $query
            ->nameLike($filters->name, 'name')
            ->exactInt('bedrooms', $filters->bedrooms)
            ->exactInt('bathrooms', $filters->bathrooms)
            ->exactInt('storeys', $filters->storeys)
            ->exactInt('garages', $filters->garages)
            ->betweenInt('price', $filters->priceMin, $filters->priceMax);
    }
}
