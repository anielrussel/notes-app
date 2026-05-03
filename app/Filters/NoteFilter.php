<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class NoteFilter extends BaseFilter
{
    public function title(Builder $query, $value)
    {
        return $query->where('title', 'like', "%{$value}%");
    }

    public function category(Builder $query, $value)
    {
        return $query->where('category', $value);
    }

    public function tags(Builder $query, $value)
    {
        $value = is_array($value) ? $value : [$value];

        return $query->where(function ($q) use ($value) {
            foreach ($value as $tag) {
                $q->whereJsonContains('tags', $tag);
            }
        });
    }
}
