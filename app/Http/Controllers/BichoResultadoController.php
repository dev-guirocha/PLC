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
        $resultados = BichoResultado::whereDate('data_resultado', $dataFiltro)
            ->orderBy('hora_resultado', 'asc')
            ->orderBy('tipo_sorteio', 'asc')
            ->get();

        // Agrupa resultados por hora e tipo de sorteio
        $resultadosAgrupados = $resultados->groupBy(function ($resultado) {
            return $resultado->hora_resultado . '_' . $resultado->tipo_sorteio;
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

        return view('bicho.resultados', [
            'resultados' => $resultadosAgrupados,
            'dataFiltro' => $dataFiltro,
            'dataFormatada' => Carbon::parse($dataFiltro)->format('d/m/Y'),
            'dataHoje' => Carbon::today()->format('Y-m-d'),
            'datasDisponiveis' => $datasDisponiveis,
        ]);
    }

    /**
     * Retorna resultados em formato JSON (API)
     */
    public function api(Request $request)
    {
        $dataFiltro = $request->input('data', Carbon::today()->format('Y-m-d'));
        
        $resultados = BichoResultado::whereDate('data_resultado', $dataFiltro)
            ->orderBy('hora_resultado', 'asc')
            ->orderBy('tipo_sorteio', 'asc')
            ->get();

        $resultadosFormatados = $resultados->map(function ($resultado) {
            return [
                'id' => $resultado->id,
                'data' => $resultado->data_resultado->format('Y-m-d'),
                'hora' => $resultado->hora_resultado->format('H:i'),
                'tipo_sorteio' => $resultado->tipo_sorteio,
                'resultados' => $resultado->resultados,
            ];
        });

        return response()->json([
            'data' => $dataFiltro,
            'resultados' => $resultadosFormatados,
        ]);
    }
}

