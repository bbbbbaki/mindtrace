<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MindMap extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'category',
        'color',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function nodes(): HasMany
    {
        return $this->hasMany(MindMapNode::class);
    }

    public function connections(): HasMany
    {
        return $this->hasMany(MindMapConnection::class);
    }
}
