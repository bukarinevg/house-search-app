<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\HouseSearchRequest;
use App\Http\Resources\HouseResource;
use App\Models\House;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class HouseController extends Controller
{
    public function index(HouseSearchRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();
        $perPage = $filters['per_page'] ?? 20;
        $query = House::query()
            ->nameLike($filters['name'] ?? null, 'name')
            ->exactInt('bedrooms', $filters['bedrooms'] ?? null)
            ->exactInt('bathrooms', $filters['bathrooms'] ?? null)
            ->exactInt('storeys', $filters['storeys'] ?? null)
            ->exactInt('garages', $filters['garages'] ?? null)
            ->betweenInt(
                'price',
                $filters['price_min'] ?? null,
                $filters['price_max'] ?? null
            )
            ->orderBy('id');
        $houses = $query->cursorPaginate($perPage);

        return HouseResource::collection($houses);
    }
}
