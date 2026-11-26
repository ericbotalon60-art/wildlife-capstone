<?php

namespace App\Models;

use Database\Factories\SpeciesFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Species extends Model
{
    /** @use HasFactory<SpeciesFactory> */
    use HasFactory;

    protected $fillable = ['common_name', 'scientific_name', 'conservation_status', 'description', 'diet', 'habitat', 'fun_facts', 'temp_min', 'temp_max'];

    protected function casts(): array
    {
        return ['fun_facts' => 'array'];
    }

    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }
}
