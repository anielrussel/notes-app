<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class NoteFilter extends BaseFilter
{
    public function title(Builder $query, $value)
    {
        $query->where('title', 'like', "%{$value}%");
    }
}
