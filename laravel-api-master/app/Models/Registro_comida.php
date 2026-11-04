<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroComida extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'registro_diario_id',
        'comida_dieta_id',
        'completada',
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
            'registro_diario_id' => 'integer',
            'comida_dieta_id' => 'integer',
            'completada' => 'boolean',
        ];
    }

    public function registroDiario(): BelongsTo
    {
        return $this->belongsTo(RegistroDiario::class);
    }

    public function comidaDieta(): BelongsTo
    {
        return $this->belongsTo(ComidaDieta::class);
    }
}
