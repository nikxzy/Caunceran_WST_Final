<?php

namespace App\Http\Filters\V1;

/**
 * The filters allowed on the reviews endpoints.
 */
class ReviewFilter extends QueryFilter
{
    // The columns clients may sort reviews by
    protected array $sortable = [
        'title',
        'rating',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    /**
     * ?createdAt=2026-08-19           one day
     * ?createdAt=2026-08-01,2026-08-31  a date range (from,to)
     */
    public function createdAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('created_at', $dates);
        }

        return $this->builder->whereDate('created_at', $value);
    }

    /**
     * ?updatedAt=... works exactly like createdAt, on the updated_at column.
     */
    public function updatedAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('updated_at', $dates);
        }

        return $this->builder->whereDate('updated_at', $value);
    }

    /**
     * ?include=author loads the requested relationships.
     */
    public function include($value)
    {
        return $this->builder->with(explode(',', $value));
    }

    /**
     * ?rating=5  or  ?rating=4,5  (one or several ratings)
     */
    public function rating($value)
    {
        return $this->builder->whereIn('rating', explode(',', $value));
    }

    /**
     * ?title=*phone*  (the * wildcard becomes SQL's % in a LIKE search)
     */
    public function title($value)
    {
        $likeStr = str_replace('*', '%', $value);

        return $this->builder->where('title', 'like', $likeStr);
    }
}
