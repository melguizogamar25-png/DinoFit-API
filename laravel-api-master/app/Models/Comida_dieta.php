<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComidaDieta extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'dieta_id',
        'alimento_id',
        'dia',
        'tipo_comida',
        'cantidad',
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
            'dieta_id' => 'integer',
            'alimento_id' => 'integer',
            'cantidad' => 'decimal:2',
        ];
    }

    public function dieta(): BelongsTo
    {
        return $this->belongsTo(Dieta::class);
    }

    public function alimento(): BelongsTo
    {
        return $this->belongsTo(Alimento::class);
    }

    public function registroComidas(): HasMany
    {
        return $this->hasMany(RegistroComida::class);
    }
}
