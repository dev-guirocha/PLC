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
        'hora_resultado' => 'string', // Mantém como string pois é do tipo TIME no banco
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
     * Filtra apenas resultados que têm número e animal preenchidos
     */
    public function getResultadosAttribute(): array
    {
        $resultados = [];
        
        // Verifica cada lugar e adiciona apenas se tiver número e animal
        for ($i = 1; $i <= 7; $i++) {
            $numero = $this->{"resultado_{$i}_numero"};
            $animal = $this->{"resultado_{$i}_animal"};
            $lugar = $this->{"resultado_{$i}_lugar"} ?? $i;
            
            if (!empty($numero) && !empty($animal)) {
                $resultados[] = [
                    'lugar' => $lugar,
                    'numero' => $numero,
                    'animal' => $animal,
                ];
            }
        }
        
        return $resultados;
    }
}
