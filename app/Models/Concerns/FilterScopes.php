<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * @method static Builder nameLike(?string $value, string $column = 'name')
 * @method static Builder exactInt(string $column, mixed $value)
 * @method static Builder betweenInt(string $column, ?int $min, ?int $max)
 */
trait FilterScopes
{
    public function scopeNameLike(Builder $query, ?string $value, string $column = 'name'): Builder
    {
        return $query->when(
            filled($value),
            fn(Builder $q) => $q->where($column, 'like', '%' . addcslashes($value, '%_\\') . '%')
        );
    }

    public function scopeExactInt(Builder $query, string $column, mixed $value): Builder
    {
        return $query->when(
            $value !== null && $value !== '',
            fn(Builder $q) => $q->where($column, (int)$value)
        );
    }

    public function scopeBetweenInt(Builder $query, string $column, ?int $min, ?int $max): Builder
    {
        return $query
            ->when($min !== null && $max !== null, fn(Builder $q) => $q->whereBetween($column, [$min, $max]))
            ->when($min !== null && $max === null, fn(Builder $q) => $q->where($column, '>=', $min))
            ->when($min === null && $max !== null, fn(Builder $q) => $q->where($column, '<=', $max));
    }
}
