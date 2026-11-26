<?php

namespace App\Models;

use Database\Factories\EnclosureFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enclosure extends Model
{
    /** @use HasFactory<EnclosureFactory> */
    use HasFactory;

    protected $fillable = ['name', 'slug', 'osm_way_id', 'description', 'latitude', 'longitude', 'route_node_id', 'status'];

    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }

    public function device(): HasOne
    {
        return $this->hasOne(Device::class);
    }

    public function routeNode(): BelongsTo
    {
        return $this->belongsTo(RouteNode::class);
    }
}
