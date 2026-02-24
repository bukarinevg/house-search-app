<?php

namespace App\Dtos;

final class HouseFilterDto
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?int $bedrooms,
        public readonly ?int $bathrooms,
        public readonly ?int $storeys,
        public readonly ?int $garages,
        public readonly ?int $priceMin,
        public readonly ?int $priceMax,
        public readonly int $perPage,
    ) {
    }
}
