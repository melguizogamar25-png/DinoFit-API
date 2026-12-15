<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroItem extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'registro_items';

    protected $fillable = [
        'registro_diario_id',
        'ejercicio_rutina_id',
        'comida_dieta_id',
        'series_completada',
        'completado',
    ];

    protected function casts(): array
    {
        return [
            'registro_diario_id' => 'integer',
            'ejercicio_rutina_id' => 'integer',
            'comida_dieta_id' => 'integer',
            'series_completada' => 'integer',
            'completado' => 'boolean',
        ];
    }

    public function registroDiario(): BelongsTo
    {
        return $this->belongsTo(RegistroDiario::class, 'registro_diario_id');
    }

    public function ejercicioRutina(): BelongsTo
    {
        return $this->belongsTo(EjercicioRutina::class, 'ejercicio_rutina_id');
    }

    public function comidaDieta(): BelongsTo
    {
        return $this->belongsTo(ComidaDieta::class, 'comida_dieta_id');
    }
}
