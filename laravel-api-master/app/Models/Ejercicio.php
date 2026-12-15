<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ejercicio extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'ejercicios';

    protected $fillable = [
        'nombre',
        'grupo_muscular',
    ];

    protected function casts(): array
    {
        return [

        ];
    }

    public function mediciones(): HasMany
    {
        return $this->hasMany(Medicion::class, 'ejercicio_id');
    }

    public function ejercicioRutinas(): HasMany
    {
        return $this->hasMany(EjercicioRutina::class, 'ejercicio_id');
    }
}
