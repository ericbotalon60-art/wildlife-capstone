<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RouteNode extends Model
{
    protected $fillable = ['osm_node_id', 'name', 'type', 'latitude', 'longitude', 'is_active'];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function outboundSegments(): HasMany
    {
        return $this->hasMany(RouteSegment::class, 'from_node_id');
    }

    public function inboundSegments(): HasMany
    {
        return $this->hasMany(RouteSegment::class, 'to_node_id');
    }

    public function enclosures(): HasMany
    {
        return $this->hasMany(Enclosure::class);
    }
}
