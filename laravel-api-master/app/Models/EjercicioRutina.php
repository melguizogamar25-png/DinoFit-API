<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EjercicioRutina extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'ejercicios_rutina';

    protected $fillable = [
        'rutina_id',
        'ejercicio_id',
        'dia',
        'series',
        'repeticiones',
        'peso_objetivo',
        'descanso',
    ];

    protected function casts(): array
    {
        return [
            'rutina_id' => 'integer',
            'ejercicio_id' => 'integer',
            'series' => 'integer',
            'repeticiones' => 'integer',
            'peso_objetivo' => 'float',
        ];
    }

    public function rutina(): BelongsTo
    {
        return $this->belongsTo(Rutina::class, 'rutina_id');
    }

    public function ejercicio(): BelongsTo
    {
        return $this->belongsTo(Ejercicio::class, 'ejercicio_id');
    }

    public function registroItems(): HasMany
    {
        return $this->hasMany(RegistroItem::class, 'ejercicio_rutina_id');
    }
}
