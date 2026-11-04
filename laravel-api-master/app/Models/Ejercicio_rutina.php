<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EjercicioRutina extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'rutina_id',
        'ejercicio_id',
        'dia',
        'series',
        'repeticiones',
        'peso_objetivo',
        'descanso',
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
            'rutina_id' => 'integer',
            'ejercicio_id' => 'integer',
            'peso_objetivo' => 'decimal:2',
        ];
    }

    public function rutina(): BelongsTo
    {
        return $this->belongsTo(Rutina::class);
    }

    public function ejercicio(): BelongsTo
    {
        return $this->belongsTo(Ejercicio::class);
    }

    public function registroEjercicios(): HasMany
    {
        return $this->hasMany(RegistroEjercicio::class);
    }
}
