<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    protected $fillable = [
        'title',
        'content',
        'user_id',
        'tags',
        'category',
        'is_pinned',
        'is_favorite',
        'is_archived'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected $casts = [
        'tags' => 'array',
        'is_pinned' => 'boolean',
        'is_favorite' => 'boolean',
        'is_archived' => 'boolean'
    ];
}
