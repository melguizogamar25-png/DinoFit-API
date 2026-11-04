<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'usuario_id',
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

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'usuario_id' => 'integer',
            'entrenador_id' => 'integer',
            'fecha_nacimiento' => 'date',
            'altura' => 'decimal:2',
            'tarifa' => 'decimal:2',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function entrenador(): BelongsTo
    {
        return $this->belongsTo(Entrenador::class);
    }

    public function marcaFuerzas(): HasMany
    {
        return $this->hasMany(MarcaFuerza::class);
    }

    public function rutinas(): HasMany
    {
        return $this->hasMany(Rutina::class);
    }

    public function medicionCorporals(): HasMany
    {
        return $this->hasMany(MedicionCorporal::class);
    }

    public function fotoProgresos(): HasMany
    {
        return $this->hasMany(FotoProgreso::class);
    }

    public function mensajes(): HasMany
    {
        return $this->hasMany(Mensaje::class);
    }

    public function dietas(): HasMany
    {
        return $this->hasMany(Dieta::class);
    }

    public function registroDiarios(): HasMany
    {
        return $this->hasMany(RegistroDiario::class);
    }
}
