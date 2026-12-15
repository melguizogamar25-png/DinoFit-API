<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dieta extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'dietas';

    protected $fillable = [
        'cliente_id',
        'nombre',
        'observaciones',
        'kcal_objetivo',
    ];

    protected function casts(): array
    {
        return [
            'cliente_id' => 'integer',
            'kcal_objetivo' => 'float',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }

    public function comidasDieta(): HasMany
    {
        return $this->hasMany(ComidaDieta::class, 'dieta_id');
    }
}
