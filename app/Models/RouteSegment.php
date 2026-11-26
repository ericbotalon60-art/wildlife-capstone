<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteSegment extends Model
{
    protected $fillable = ['osm_way_id', 'osm_segment_index', 'from_node_id', 'to_node_id', 'name', 'geometry', 'is_bidirectional', 'is_open'];

    protected function casts(): array
    {
        return [
            'geometry' => 'array',
            'is_bidirectional' => 'boolean',
            'is_open' => 'boolean',
        ];
    }

    public function fromNode(): BelongsTo
    {
        return $this->belongsTo(RouteNode::class, 'from_node_id');
    }

    public function toNode(): BelongsTo
    {
        return $this->belongsTo(RouteNode::class, 'to_node_id');
    }
}
