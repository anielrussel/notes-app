<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class UserFilter extends BaseFilter
{
    public function name(Builder $query, $value)
    {
        $query->where('name', 'like', "%{$value}%");
    }

    public function email(Builder $query, $value)
    {
        $query->where('email', 'like', "%{$value}%");
    }
}
