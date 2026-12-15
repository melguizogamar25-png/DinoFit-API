<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alimento extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'alimentos';

    protected $fillable = [
        'nombre',
        'kcal',
        'proteinas',
        'carbohidratos',
        'grasas',
    ];

    protected function casts(): array
    {
        return [
            'kcal' => 'float',
            'proteinas' => 'float',
            'carbohidratos' => 'float',
            'grasas' => 'float',
        ];
    }

    public function comidasDieta(): HasMany
    {
        return $this->hasMany(ComidaDieta::class, 'alimento_id');
    }
}
