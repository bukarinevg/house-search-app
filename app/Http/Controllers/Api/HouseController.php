<?php

namespace App\Http\Controllers\Api;

use App\Dtos\HouseFilterDto;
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
        $filterDto = new HouseFilterDto(
            $filters['name'] ?? null,
            $filters['bedrooms'] ?? null,
            $filters['bathrooms'] ?? null,
            $filters['storeys'] ?? null,
            $filters['garages'] ?? null,
            $filters['price_min'] ?? null,
            $filters['price_max'] ?? null,
            $filters['per_page'] = $filters['per_page'] ?? 20
        );

        $houses = House::query()
            ->applyFilters($filterDto)
            ->orderBy('id')
            ->cursorPaginate($filterDto->perPage);

        return HouseResource::collection($houses);
    }
}
