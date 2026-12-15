<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'email',
        'contrasena',
        'rol',
        'telefono',
        'entrenador_id',
        'fecha_nacimiento',
        'genero',
        'dni',
        'direccion',
        'codigo_postal',
        'altura',
        'nivel_actividad',
        'tarifa',
        'metodo_pago',
    ];

    protected $hidden = ['contrasena'];

    protected function casts(): array
    {
        return [
            'entrenador_id' => 'integer',
            'fecha_nacimiento' => 'date',
            'altura' => 'float',
            'tarifa' => 'float',
            'contrasena' => 'hashed',
        ];
    }

    public function entrenador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'entrenador_id');
    }

    public function clientes(): HasMany
    {
        return $this->hasMany(Usuario::class, 'entrenador_id');
    }

    public function rutinas(): HasMany
    {
        return $this->hasMany(Rutina::class, 'cliente_id');
    }

    public function mediciones(): HasMany
    {
        return $this->hasMany(Medicion::class, 'cliente_id');
    }

    public function fotosProgreso(): HasMany
    {
        return $this->hasMany(FotoProgreso::class, 'cliente_id');
    }

    public function mensajes(): HasMany
    {
        return $this->hasMany(Mensaje::class, 'cliente_id');
    }

    public function dietas(): HasMany
    {
        return $this->hasMany(Dieta::class, 'cliente_id');
    }

    public function registrosDiarios(): HasMany
    {
        return $this->hasMany(RegistroDiario::class, 'cliente_id');
    }
}
