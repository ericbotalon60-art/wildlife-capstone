<?php

namespace App\Models;

use Database\Factories\AlertFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    /** @use HasFactory<AlertFactory> */
    use HasFactory;

    protected $fillable = ['enclosure_id', 'device_id', 'severity', 'message', 'triggered_at', 'acknowledged_at'];

    protected function casts(): array
    {
        return ['triggered_at' => 'datetime', 'acknowledged_at' => 'datetime'];
    }

    public function enclosure(): BelongsTo
    {
        return $this->belongsTo(Enclosure::class);
    }
}
