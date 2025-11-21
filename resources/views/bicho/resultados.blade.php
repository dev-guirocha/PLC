<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Resultados do Jogo do Bicho - {{ env('APP_NAME') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @php $custom = \Helper::getCustom() @endphp
    <style>
        body {
            background-color: {{ $custom['background_geral'] ?? '#002008' }};
            color: {{ $custom['text_color'] ?? '#ffffff' }};
            font-family: {{ $custom['font_family_default'] ?? "'Roboto Condensed', sans-serif" }};
        }
        .card {
            background-color: {{ $custom['card_color'] ?? '#1e2319' }};
            border: 1px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }};
        }
        .input-field {
            background-color: {{ $custom['input_primary'] ?? '#323637' }};
            border: 1px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }};
            color: {{ $custom['text_color'] ?? '#ffffff' }};
        }
        .btn-primary {
            background-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};
            color: {{ $custom['navbar_button_text_registro'] ?? '#ffffff' }};
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
        .text-title {
            color: {{ $custom['title_color'] ?? '#03fc77' }};
        }
        .text-sub {
            color: {{ $custom['sub_text_color'] ?? '#bfffbf' }};
        }
    </style>
</head>
<body>
<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8" style="background-color: {{ $custom['background_geral'] ?? '#002008' }};">
    <div class="max-w-7xl mx-auto">
        <!-- Cabeçalho -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold mb-2 text-title">
                Jogo do Bicho
            </h1>
            <p class="text-sm text-sub">
                Acompanhe resultados e faça suas apostas
            </p>
        </div>

        <!-- Tabs de Navegação -->
        <div class="mb-6">
            <div class="flex space-x-2 border-b border-gray-700">
                <button 
                    onclick="showTab('resultados')" 
                    id="tab-resultados"
                    class="px-6 py-3 font-medium text-sm transition-colors tab-button active"
                    style="border-bottom: 2px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};"
                >
                    Resultados
                </button>
                <button 
                    onclick="showTab('apostar')" 
                    id="tab-apostar"
                    class="px-6 py-3 font-medium text-sm transition-colors tab-button"
                    style="color: {{ $custom['text_color'] ?? '#ffffff' }};"
                >
                    Apostar
                </button>
            </div>
        </div>

        <!-- Seção: Resultados -->
        <div id="section-resultados" class="tab-content">

        <!-- Filtro de Data -->
        <div class="mb-6">
            <form method="GET" action="/games/jogo-do-bicho" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label for="data" class="block text-sm font-medium mb-2 text-white">
                        Filtrar por Data
                    </label>
                    <input 
                        type="date" 
                        id="data" 
                        name="data" 
                        value="{{ $dataFiltro }}"
                        class="w-full px-4 py-2 rounded-lg border input-field text-white"
                        onchange="this.form.submit()"
                    >
                </div>
                <div>
                    <button 
                        type="button"
                        onclick="window.location.href='/games/jogo-do-bicho?data={{ $dataHoje }}'"
                        class="px-4 py-2 rounded-lg font-medium transition-colors btn-primary"
                    >
                        Hoje
                    </button>
                </div>
            </form>
        </div>

        <!-- Debug Info -->
        <div class="mb-6 p-4 rounded-lg card">
            <h3 class="text-sm font-bold mb-2 text-white">Informações de Debug:</h3>
            <div class="text-xs space-y-1 text-gray-400">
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
                <div class="inline-block p-6 rounded-lg card">
                    <p class="text-lg mb-2 text-white">
                        Nenhum resultado encontrado para esta data.
                    </p>
                    @if(isset($datasDisponiveis) && $datasDisponiveis->isNotEmpty())
                        <p class="text-sm mb-4 text-gray-400">
                            <strong>Datas disponíveis:</strong><br>
                            @foreach($datasDisponiveis->take(10) as $data)
                                <a href="/games/jogo-do-bicho?data={{ $data['value'] }}" 
                                   class="underline ml-2 inline-block mt-1 text-blue-400 hover:text-blue-300">{{ $data['label'] }}</a>
                            @endforeach
                        </p>
                    @else
                        <p class="text-sm mb-4 text-gray-400">
                            Não há resultados cadastrados no banco de dados.
                        </p>
                        <p class="text-xs mt-4 text-gray-400">
                            <strong>Dica:</strong> Verifique se os dados foram importados corretamente no banco de dados.
                            Acesse <a href="/bicho/debug" class="underline text-blue-400 hover:text-blue-300">/bicho/debug</a> para mais informações.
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
                    
                    <div class="rounded-lg overflow-hidden shadow-lg card">
                        <!-- Cabeçalho do Grupo -->
                        <div class="px-6 py-4 border-b border-gray-700">
                            <div class="flex items-center justify-between flex-wrap gap-4">
                                <div>
                                    <h2 class="text-xl font-bold text-white">
                                        {{ $hora }}h - {{ $tipoSorteio }}
                                    </h2>
                                    <p class="text-sm mt-1 text-gray-400">
                                        {{ $dataFormatada }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Tabela de Resultados -->
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-gray-800">
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">
                                            Lugar
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">
                                            Número
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-white">
                                            Animal
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-700">
                                    @foreach($grupoResultados as $resultado)
                                        @php
                                            $resultadosArray = $resultado->resultados;
                                        @endphp
                                        @foreach($resultadosArray as $res)
                                            @if(!empty($res['numero']) && !empty($res['animal']))
                                                <tr class="hover:bg-gray-800 transition-colors">
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full font-bold text-sm bg-blue-600 text-white">
                                                            {{ $res['lugar'] }}º
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span class="font-mono font-semibold text-white">
                                                            {{ $res['numero'] }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <span class="font-medium text-white">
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

        <!-- Seção: Apostar -->
        <div id="section-apostar" class="tab-content hidden">
            <div class="rounded-lg overflow-hidden shadow-lg card p-6">
                <h2 class="text-2xl font-bold mb-4 text-title">Fazer Aposta</h2>
                <p class="text-sm mb-6 text-sub">
                    Escolha o horário, tipo de sorteio e faça sua aposta
                </p>

                <form id="aposta-form" class="space-y-6">
                    @csrf
                    
                    <!-- Seleção de Horário -->
                    <div>
                        <label for="horario" class="block text-sm font-medium mb-2 text-white">
                            Horário do Sorteio
                        </label>
                        <select 
                            id="horario" 
                            name="horario"
                            class="w-full px-4 py-2 rounded-lg border input-field text-white"
                            required
                        >
                            <option value="">Selecione o horário</option>
                            <option value="09:00">09:00 - Manhã</option>
                            <option value="11:00">11:00 - Meio-dia</option>
                            <option value="14:00">14:00 - Tarde</option>
                            <option value="16:00">16:00 - Tarde</option>
                            <option value="18:00">18:00 - Noite</option>
                            <option value="20:00">20:00 - Noite</option>
                            <option value="21:00">21:00 - Noite</option>
                        </select>
                    </div>

                    <!-- Tipo de Sorteio -->
                    <div>
                        <label for="tipo_sorteio" class="block text-sm font-medium mb-2 text-white">
                            Tipo de Sorteio
                        </label>
                        <select 
                            id="tipo_sorteio" 
                            name="tipo_sorteio"
                            class="w-full px-4 py-2 rounded-lg border input-field text-white"
                            required
                        >
                            <option value="">Selecione o tipo</option>
                            <option value="PPT">PPT</option>
                            <option value="PT">PT</option>
                            <option value="1º">1º</option>
                            <option value="2º">2º</option>
                            <option value="3º">3º</option>
                            <option value="4º">4º</option>
                            <option value="5º">5º</option>
                        </select>
                    </div>

                    <!-- Número/Animal -->
                    <div>
                        <label for="numero" class="block text-sm font-medium mb-2 text-white">
                            Número (00 a 99) ou Animal
                        </label>
                        <input 
                            type="text" 
                            id="numero" 
                            name="numero"
                            placeholder="Ex: 01 ou AVESTRUZ"
                            class="w-full px-4 py-2 rounded-lg border input-field text-white"
                            required
                            maxlength="20"
                        >
                        <p class="text-xs mt-1 text-gray-400">
                            Digite um número de 00 a 99 ou o nome do animal
                        </p>
                    </div>

                    <!-- Valor da Aposta -->
                    <div>
                        <label for="valor" class="block text-sm font-medium mb-2 text-white">
                            Valor da Aposta (R$)
                        </label>
                        <input 
                            type="number" 
                            id="valor" 
                            name="valor"
                            step="0.01"
                            min="1"
                            placeholder="0.00"
                            class="w-full px-4 py-2 rounded-lg border input-field text-white"
                            required
                        >
                    </div>

                    <!-- Botão de Apostar -->
                    <div>
                        <button 
                            type="submit"
                            class="w-full px-6 py-3 rounded-lg font-medium transition-colors btn-primary"
                        >
                            Confirmar Aposta
                        </button>
                    </div>
                </form>

                <!-- Informações -->
                <div class="mt-6 p-4 rounded-lg" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }};">
                    <h3 class="text-sm font-bold mb-2 text-white">Como Funciona:</h3>
                    <ul class="text-xs space-y-1 text-gray-400">
                        <li>• Escolha o horário e tipo de sorteio</li>
                        <li>• Selecione um número (00-99) ou animal</li>
                        <li>• Defina o valor da aposta</li>
                        <li>• Confirme sua aposta</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showTab(tabName) {
        // Esconde todas as seções
        document.querySelectorAll('.tab-content').forEach(section => {
            section.classList.add('hidden');
        });
        
        // Remove active de todos os botões
        document.querySelectorAll('.tab-button').forEach(button => {
            button.style.borderBottom = 'none';
            button.style.color = '{{ $custom["text_color"] ?? "#ffffff" }}';
        });
        
        // Mostra a seção selecionada
        document.getElementById('section-' + tabName).classList.remove('hidden');
        
        // Ativa o botão selecionado
        const activeButton = document.getElementById('tab-' + tabName);
        activeButton.style.borderBottom = '2px solid {{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        activeButton.style.color = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
    }

    // Formulário de aposta (placeholder - implementar lógica de backend)
    document.getElementById('aposta-form').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Funcionalidade de aposta será implementada em breve!');
        // Aqui você pode adicionar a lógica de envio para o backend
    });
</script>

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
    .tab-button {
        cursor: pointer;
    }
    .tab-button:hover {
        opacity: 0.8;
    }
</style>
</body>
</html>

