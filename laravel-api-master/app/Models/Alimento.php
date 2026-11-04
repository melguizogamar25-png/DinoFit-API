<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alimento extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nombre',
        'kcal',
        'proteinas',
        'carbohidratos',
        'grasas',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'kcal' => 'decimal:2',
            'proteinas' => 'decimal:2',
            'carbohidratos' => 'decimal:2',
            'grasas' => 'decimal:2',
        ];
    }

    public function comidaDietas(): HasMany
    {
        return $this->hasMany(ComidaDieta::class);
    }
}
