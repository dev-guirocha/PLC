@extends('layouts.app')

@section('content')
<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8" style="background-color: var(--background_geral);">
    <div class="max-w-7xl mx-auto">
        <!-- Cabeçalho -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold mb-2" style="color: var(--title-color);">
                Resultados do Jogo do Bicho
            </h1>
            <p class="text-sm" style="color: var(--sub-text-color);">
                Confira os resultados dos sorteios
            </p>
        </div>

        <!-- Filtro de Data -->
        <div class="mb-6">
            <form method="GET" action="{{ route('bicho.resultados') }}" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label for="data" class="block text-sm font-medium mb-2" style="color: var(--text-color);">
                        Filtrar por Data
                    </label>
                    <input 
                        type="date" 
                        id="data" 
                        name="data" 
                        value="{{ $dataFiltro }}"
                        class="w-full px-4 py-2 rounded-lg border"
                        style="background-color: var(--input-primary); color: var(--text-color); border-color: var(--border-color);"
                        onchange="this.form.submit()"
                    >
                </div>
                <div>
                    <button 
                        type="button"
                        onclick="window.location.href='{{ route('bicho.resultados', ['data' => $dataHoje]) }}'"
                        class="px-4 py-2 rounded-lg font-medium transition-colors"
                        style="background-color: var(--ci-primary-color); color: white;"
                    >
                        Hoje
                    </button>
                </div>
            </form>
        </div>

        <!-- Debug Info -->
        <div class="mb-6 p-4 rounded-lg" style="background-color: var(--card-color); border: 1px solid var(--border-color);">
            <h3 class="text-sm font-bold mb-2" style="color: var(--title-color);">Informações de Debug:</h3>
            <div class="text-xs space-y-1" style="color: var(--sub-text-color);">
                <p><strong>Data filtrada:</strong> {{ $dataFiltro ?? 'N/A' }}</p>
                <p><strong>Total encontrado para esta data:</strong> {{ $totalResultados ?? 0 }}</p>
                @if(isset($totalGeral))
                    <p><strong>Total geral no banco:</strong> {{ $totalGeral }}</p>
                @endif
                @if(isset($datasDisponiveis) && $datasDisponiveis->isNotEmpty())
                    <p><strong>Datas disponíveis:</strong> {{ $datasDisponiveis->count() }}</p>
                    <p><strong>Primeiras datas:</strong> 
                        @foreach($datasDisponiveis->take(3) as $data)
                            {{ $data['label'] }} ({{ $data['value'] }})
                        @endforeach
                    </p>
                @endif
                @if(isset($erro))
                    <p class="text-red-500"><strong>ERRO:</strong> {{ $erro }}</p>
                @endif
            </div>
        </div>

        <!-- Resultados -->
        @if(!isset($resultados) || $resultados->isEmpty())
            <div class="text-center py-12">
                <div class="inline-block p-6 rounded-lg" style="background-color: var(--card-color);">
                    <p class="text-lg mb-2" style="color: var(--text-color);">
                        Nenhum resultado encontrado para esta data.
                    </p>
                    @if(isset($datasDisponiveis) && $datasDisponiveis->isNotEmpty())
                        <p class="text-sm mb-4" style="color: var(--sub-text-color);">
                            <strong>Datas disponíveis:</strong><br>
                            @foreach($datasDisponiveis->take(10) as $data)
                                <a href="{{ route('bicho.resultados', ['data' => $data['value']]) }}" 
                                   class="underline ml-2 inline-block mt-1">{{ $data['label'] }}</a>
                            @endforeach
                        </p>
                    @else
                        <p class="text-sm mb-4" style="color: var(--sub-text-color);">
                            Não há resultados cadastrados no banco de dados.
                        </p>
                        <p class="text-xs mt-4" style="color: var(--sub-text-color);">
                            <strong>Dica:</strong> Verifique se os dados foram importados corretamente no banco de dados.
                            Acesse <a href="{{ route('bicho.debug') }}" class="underline">/bicho/debug</a> para mais informações.
                        </p>
                    @endif
                </div>
            </div>
        @elseif(isset($resultados) && $resultados->isNotEmpty())
            <div class="space-y-6">
                @foreach($resultados as $grupo => $grupoResultados)
                    @php
                        $primeiroResultado = $grupoResultados->first();
                        // Formata a hora corretamente
                        $hora = $primeiroResultado->hora_resultado;
                        if (is_string($hora)) {
                            $hora = \Carbon\Carbon::parse($hora)->format('H:i');
                        } elseif ($hora instanceof \Carbon\Carbon) {
                            $hora = $hora->format('H:i');
                        } else {
                            $hora = date('H:i', strtotime($hora));
                        }
                        $tipoSorteio = $primeiroResultado->tipo_sorteio ?? 'SEM TIPO';
                    @endphp
                    
                    <div class="rounded-lg overflow-hidden shadow-lg" style="background-color: var(--card-color);">
                        <!-- Cabeçalho do Grupo -->
                        <div class="px-6 py-4 border-b" style="border-color: var(--border-color);">
                            <div class="flex items-center justify-between flex-wrap gap-4">
                                <div>
                                    <h2 class="text-xl font-bold" style="color: var(--title-color);">
                                        {{ $hora }}h - {{ $tipoSorteio }}
                                    </h2>
                                    <p class="text-sm mt-1" style="color: var(--sub-text-color);">
                                        {{ $dataFormatada }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Tabela de Resultados -->
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr style="background-color: var(--input-primary);">
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-color);">
                                            Lugar
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-color);">
                                            Número
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-color);">
                                            Animal
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y" style="border-color: var(--border-color);">
                                    @foreach($grupoResultados as $resultado)
                                        @php
                                            $resultadosArray = $resultado->resultados;
                                        @endphp
                                        @foreach($resultadosArray as $res)
                                            @if(!empty($res['numero']) && !empty($res['animal']))
                                                <tr class="hover:opacity-80 transition-opacity">
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full font-bold text-sm"
                                                            style="background-color: var(--ci-primary-color); color: white;">
                                                            {{ $res['lugar'] }}º
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span class="font-mono font-semibold" style="color: var(--text-color);">
                                                            {{ $res['numero'] }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <span class="font-medium" style="color: var(--text-color);">
                                                            {{ $res['animal'] }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>
    @media (max-width: 640px) {
        table {
            font-size: 0.875rem;
        }
        .px-6 {
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }
</style>
@endsection

