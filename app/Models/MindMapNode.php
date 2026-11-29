<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MindMapNode extends Model
{
    protected $fillable = [
        'mind_map_id',
        'title',
        'description',
        'position_x',
        'position_y',
        'color',
    ];

    public function mindMap(): BelongsTo
    {
        return $this->belongsTo(MindMap::class);
    }

    public function outgoingConnections(): HasMany
    {
        return $this->hasMany(MindMapConnection::class, 'from_node_id');
    }

    public function incomingConnections(): HasMany
    {
        return $this->hasMany(MindMapConnection::class, 'to_node_id');
    }
}