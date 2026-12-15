<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rutina extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'rutinas';

    protected $fillable = [
        'cliente_id',
        'nombre',
        'descripcion',
    ];

    protected function casts(): array
    {
        return [
            'cliente_id' => 'integer',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }

    public function ejercicioRutinas(): HasMany
    {
        return $this->hasMany(EjercicioRutina::class, 'rutina_id');
    }
}
