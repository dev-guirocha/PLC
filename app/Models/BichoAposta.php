<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BichoAposta extends Model
{
    use HasFactory;

    protected $table = 'bicho_apostas';

    protected $fillable = [
        'user_id',
        'origem',
        'tipo_sorteio',
        'tipo_aposta',
        'premio',
        'horario',
        'data_sorteio',
        'hora_sorteio',
        'numeros',
        'tipo_valor',
        'valor',
        'valor_por_numero',
        'valor_total',
        'status',
        'resultado_status',
        'valor_ganho',
        'comprovante_code',
    ];

    protected $casts = [
        'numeros' => 'array',
        'data_sorteio' => 'date',
        'valor' => 'decimal:2',
        'valor_por_numero' => 'decimal:2',
        'valor_total' => 'decimal:2',
        'valor_ganho' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

