<?php

namespace App\Http\Controllers;

use App\Models\BichoResultado;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BichoResultadoController extends Controller
{
    /**
     * Exibe a página de resultados do jogo do bicho
     */
    public function index(Request $request)
    {
        $dataFiltro = $request->input('data', Carbon::today()->format('Y-m-d'));
        
        // Busca resultados do dia selecionado, ordenados por hora
        $query = BichoResultado::query();
        
        if ($dataFiltro) {
            $query->whereDate('data_resultado', $dataFiltro);
        }
        
        $resultados = $query->orderBy('hora_resultado', 'asc')
            ->orderBy('tipo_sorteio', 'asc')
            ->get();

        // Agrupa resultados por hora e tipo de sorteio
        $resultadosAgrupados = $resultados->groupBy(function ($resultado) {
            // Formata a hora corretamente
            $hora = $resultado->hora_resultado;
            if (is_string($hora)) {
                $hora = \Carbon\Carbon::parse($hora)->format('H:i');
            } elseif ($hora instanceof \Carbon\Carbon) {
                $hora = $hora->format('H:i');
            } else {
                $hora = date('H:i', strtotime($hora));
            }
            return $hora . '_' . ($resultado->tipo_sorteio ?? 'SEM_TIPO');
        });

        // Busca datas disponíveis para o filtro
        $datasDisponiveis = BichoResultado::selectRaw('DATE(data_resultado) as data')
            ->distinct()
            ->orderBy('data', 'desc')
            ->pluck('data')
            ->map(function ($data) {
                return [
                    'value' => $data,
                    'label' => Carbon::parse($data)->format('d/m/Y')
                ];
            });

        // Se não houver resultados para a data selecionada, tenta buscar a data mais recente
        if ($resultados->isEmpty() && $datasDisponiveis->isNotEmpty()) {
            $dataMaisRecente = $datasDisponiveis->first()['value'];
            $dataFiltro = $dataMaisRecente;
            
            $resultados = BichoResultado::whereDate('data_resultado', $dataMaisRecente)
                ->orderBy('hora_resultado', 'asc')
                ->orderBy('tipo_sorteio', 'asc')
                ->get();
            
            $resultadosAgrupados = $resultados->groupBy(function ($resultado) {
                $hora = $resultado->hora_resultado;
                if (is_string($hora)) {
                    $hora = \Carbon\Carbon::parse($hora)->format('H:i');
                } elseif ($hora instanceof \Carbon\Carbon) {
                    $hora = $hora->format('H:i');
                } else {
                    $hora = date('H:i', strtotime($hora));
                }
                return $hora . '_' . ($resultado->tipo_sorteio ?? 'SEM_TIPO');
            });
        }

        return view('bicho.resultados', [
            'resultados' => $resultadosAgrupados,
            'dataFiltro' => $dataFiltro,
            'dataFormatada' => Carbon::parse($dataFiltro)->format('d/m/Y'),
            'dataHoje' => Carbon::today()->format('Y-m-d'),
            'datasDisponiveis' => $datasDisponiveis,
            'totalResultados' => $resultados->count(),
        ]);
    }

    /**
     * Retorna resultados em formato JSON (API)
     */
    public function api(Request $request)
    {
        $dataFiltro = $request->input('data', Carbon::today()->format('Y-m-d'));
        
        $query = BichoResultado::query();
        
        if ($dataFiltro) {
            $query->whereDate('data_resultado', $dataFiltro);
        }
        
        $resultados = $query->orderBy('hora_resultado', 'asc')
            ->orderBy('tipo_sorteio', 'asc')
            ->get();

        $resultadosFormatados = $resultados->map(function ($resultado) {
            // Formata a hora corretamente
            $hora = $resultado->hora_resultado;
            if (is_string($hora)) {
                $hora = Carbon::parse($hora)->format('H:i');
            } elseif ($hora instanceof Carbon) {
                $hora = $hora->format('H:i');
            } else {
                $hora = date('H:i', strtotime($hora));
            }
            
            return [
                'id' => $resultado->id,
                'data' => $resultado->data_resultado->format('Y-m-d'),
                'hora' => $hora,
                'tipo_sorteio' => $resultado->tipo_sorteio,
                'resultados' => $resultado->resultados,
            ];
        });

        return response()->json([
            'data' => $dataFiltro,
            'total' => $resultados->count(),
            'resultados' => $resultadosFormatados,
        ]);
    }
    
    /**
     * Método de debug para verificar dados no banco
     */
    public function debug()
    {
        $total = BichoResultado::count();
        $ultimos = BichoResultado::orderBy('created_at', 'desc')->take(5)->get();
        $datas = BichoResultado::selectRaw('DATE(data_resultado) as data')
            ->distinct()
            ->orderBy('data', 'desc')
            ->pluck('data');
        
        return response()->json([
            'total_registros' => $total,
            'datas_disponiveis' => $datas,
            'ultimos_registros' => $ultimos->map(function ($r) {
                return [
                    'id' => $r->id,
                    'data' => $r->data_resultado,
                    'hora' => $r->hora_resultado,
                    'tipo' => $r->tipo_sorteio,
                ];
            }),
        ]);
    }
}

