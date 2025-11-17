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
        // TESTE: Retorno direto para verificar se a rota funciona
        if ($request->has('test')) {
            return response('<h1>ROTA FUNCIONANDO!</h1><p>Se você vê isso, a rota está OK.</p>', 200)
                ->header('Content-Type', 'text/html; charset=utf-8');
        }
        
        // Força retorno HTML direto para debug
        if ($request->has('html')) {
            return response('<html><body><h1>HTML DIRETO FUNCIONANDO!</h1><p>Controller está sendo chamado.</p></body></html>', 200)
                ->header('Content-Type', 'text/html; charset=utf-8');
        }
        
        try {
            $dataFiltro = $request->input('data', Carbon::today()->format('Y-m-d'));
            
            // Debug: Verifica total de registros no banco
            $totalGeral = BichoResultado::count();
            
            // Busca resultados do dia selecionado, ordenados por hora
            $query = BichoResultado::query();
            
            if ($dataFiltro) {
                $query->whereDate('data_resultado', $dataFiltro);
            }
            
            $resultados = $query->orderBy('hora_resultado', 'asc')
                ->orderBy('tipo_sorteio', 'asc')
                ->get();
        } catch (\Exception $e) {
            // Em caso de erro, retorna informações de debug
            \Log::error('Erro em BichoResultadoController: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return view('bicho.resultados', [
                'resultados' => collect([]),
                'dataFiltro' => $dataFiltro ?? Carbon::today()->format('Y-m-d'),
                'dataFormatada' => Carbon::parse($dataFiltro ?? Carbon::today())->format('d/m/Y'),
                'dataHoje' => Carbon::today()->format('Y-m-d'),
                'datasDisponiveis' => collect([]),
                'totalResultados' => 0,
                'totalGeral' => 0,
                'erro' => $e->getMessage(),
            ]);
        }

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
        
        // Garante que resultadosAgrupados sempre existe
        if (!isset($resultadosAgrupados)) {
            $resultadosAgrupados = collect([]);
        }

        // Tenta usar a view simples primeiro para debug
        $viewName = $request->has('simples') ? 'bicho.resultados_simples' : 'bicho.resultados';
        
        try {
            $view = view($viewName, [
                'resultados' => $resultadosAgrupados,
                'dataFiltro' => $dataFiltro,
                'dataFormatada' => Carbon::parse($dataFiltro)->format('d/m/Y'),
                'dataHoje' => Carbon::today()->format('Y-m-d'),
                'datasDisponiveis' => $datasDisponiveis,
                'totalResultados' => $resultados->count(),
                'totalGeral' => $totalGeral ?? 0,
                'queryDebug' => [
                    'data_filtro' => $dataFiltro,
                    'total_encontrado' => $resultados->count(),
                    'total_geral_banco' => $totalGeral ?? 0,
                ],
            ]);
            
            // Força retorno como response HTTP com headers corretos
            return response($view->render(), 200)
                ->header('Content-Type', 'text/html; charset=utf-8');
        } catch (\Exception $e) {
            \Log::error('Erro ao renderizar view: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response('<h1>Erro ao renderizar view</h1><p>' . htmlspecialchars($e->getMessage()) . '</p><pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>', 500)
                ->header('Content-Type', 'text/html; charset=utf-8');
        }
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
        try {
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
        } catch (\Exception $e) {
            return response()->json([
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }
    
    /**
     * Método de teste simples
     */
    public function test()
    {
        try {
            $total = BichoResultado::count();
            return response()->view('bicho.test', ['total' => $total], 200)
                ->header('Content-Type', 'text/html; charset=utf-8');
        } catch (\Exception $e) {
            return response('ERRO: ' . $e->getMessage(), 500)
                ->header('Content-Type', 'text/html; charset=utf-8');
        }
    }
}

