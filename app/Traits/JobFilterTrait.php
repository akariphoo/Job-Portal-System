<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait JobFilterTrait
{
    public function applyJobFilters(Builder $query, array $filters)
    {
        if (!empty($filters['title'])) {
            $query->where('title', 'like', '%' . $filters['title'] . '%');
        }

        if (!empty($filters['location'])) {
            $query->where('location', 'like', '%' . $filters['location'] . '%');
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        return $query;
    }
}
