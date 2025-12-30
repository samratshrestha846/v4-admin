<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * @BaseFilter
 *
 * @property string $baseFilterKey
 * @property string $filterKey
 */
abstract class BaseFilter
{
    public const BASE_FILTER_KEY = 'filterable';

    private string $baseFilterKey;

    public function __construct(protected string $filterKey)
    {
        $this->baseFilterKey = self::BASE_FILTER_KEY;
    }

    abstract public function applyFilter(Builder $query, Request $request): Builder;

    public function setFilter(string $filterKey): void
    {
        $this->filterKey = $filterKey;
    }

    public function getBaseFilterKey(): string
    {
        return $this->baseFilterKey;
    }
}
