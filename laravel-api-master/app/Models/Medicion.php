<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Medicion extends Model
{
    // Laravel pluraliza en inglés, así que indicamos el nombre de la tabla a mano
    protected $table = 'mediciones';

    protected $fillable = [
        'cliente_id',
        'ejercicio_id',
        'fecha',
        'tipo',
        'valor',
    ];

    protected function casts(): array
    {
        return [
            'cliente_id' => 'integer',
            'ejercicio_id' => 'integer',
            'fecha' => 'date',
            'valor' => 'float',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }

    public function ejercicio(): BelongsTo
    {
        return $this->belongsTo(Ejercicio::class, 'ejercicio_id');
    }
}
