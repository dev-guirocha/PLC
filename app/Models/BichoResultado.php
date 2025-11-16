<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BichoResultado extends Model
{
    use HasFactory;

    protected $table = 'bicho_resultados';

    protected $fillable = [
        'data_resultado',
        'hora_resultado',
        'tipo_sorteio',
        'resultado_1_lugar',
        'resultado_1_numero',
        'resultado_1_animal',
        'resultado_2_lugar',
        'resultado_2_numero',
        'resultado_2_animal',
        'resultado_3_lugar',
        'resultado_3_numero',
        'resultado_3_animal',
        'resultado_4_lugar',
        'resultado_4_numero',
        'resultado_4_animal',
        'resultado_5_lugar',
        'resultado_5_numero',
        'resultado_5_animal',
        'resultado_6_lugar',
        'resultado_6_numero',
        'resultado_6_animal',
        'resultado_7_lugar',
        'resultado_7_numero',
        'resultado_7_animal',
    ];

    protected $casts = [
        'data_resultado' => 'date',
        'hora_resultado' => 'datetime',
        'resultado_1_lugar' => 'integer',
        'resultado_2_lugar' => 'integer',
        'resultado_3_lugar' => 'integer',
        'resultado_4_lugar' => 'integer',
        'resultado_5_lugar' => 'integer',
        'resultado_6_lugar' => 'integer',
        'resultado_7_lugar' => 'integer',
    ];

    /**
     * Retorna os resultados em formato de array
     */
    public function getResultadosAttribute(): array
    {
        return [
            [
                'lugar' => $this->resultado_1_lugar,
                'numero' => $this->resultado_1_numero,
                'animal' => $this->resultado_1_animal,
            ],
            [
                'lugar' => $this->resultado_2_lugar,
                'numero' => $this->resultado_2_numero,
                'animal' => $this->resultado_2_animal,
            ],
            [
                'lugar' => $this->resultado_3_lugar,
                'numero' => $this->resultado_3_numero,
                'animal' => $this->resultado_3_animal,
            ],
            [
                'lugar' => $this->resultado_4_lugar,
                'numero' => $this->resultado_4_numero,
                'animal' => $this->resultado_4_animal,
            ],
            [
                'lugar' => $this->resultado_5_lugar,
                'numero' => $this->resultado_5_numero,
                'animal' => $this->resultado_5_animal,
            ],
            [
                'lugar' => $this->resultado_6_lugar,
                'numero' => $this->resultado_6_numero,
                'animal' => $this->resultado_6_animal,
            ],
            [
                'lugar' => $this->resultado_7_lugar,
                'numero' => $this->resultado_7_numero,
                'animal' => $this->resultado_7_animal,
            ],
        ];
    }
}
