<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Resultados do Jogo do Bicho - {{ env('APP_NAME') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @php $custom = \Helper::getCustom() @endphp
    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow-x: hidden !important;
        }
        body {
            background-color: {{ $custom['background_geral'] ?? '#002008' }};
            color: {{ $custom['text_color'] ?? '#ffffff' }};
            font-family: {{ $custom['font_family_default'] ?? "'Roboto Condensed', sans-serif" }};
        }
        .min-h-screen {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: hidden !important;
        }
        .max-w-7xl {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .tab-content {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: visible !important;
        }
        .card {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: visible !important;
        }
        table {
            width: 100% !important;
            max-width: 100% !important;
            table-layout: auto;
        }
        .overflow-x-auto {
            overflow-x: visible !important;
        }
        #section-resultados, #section-apostar {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: visible !important;
        }
        .grid {
            width: 100% !important;
            max-width: 100% !important;
        }
        .space-y-6 > * {
            width: 100% !important;
            max-width: 100% !important;
        }
        .wizard-content {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: visible !important;
        }
        .grid {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: visible !important;
        }
        .flex {
            width: 100% !important;
            max-width: 100% !important;
            flex-wrap: wrap !important;
        }
        /* Wizard container - força horizontal */
        .wizard-progress-container {
            overflow: hidden !important;
            width: 100% !important;
        }
        .wizard-progress-container > .flex,
        .wizard-progress-container > div > .flex {
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            overflow: hidden !important;
            width: auto !important;
            max-width: 100% !important;
        }
        .wizard-progress-container .wizard-step {
            display: inline-flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            flex-shrink: 0 !important;
            flex-grow: 0 !important;
            min-width: fit-content !important;
        }
        .wizard-progress-container .wizard-line {
            display: inline-block !important;
            flex-shrink: 0 !important;
            flex-grow: 0 !important;
            min-width: 20px !important;
            max-width: 30px !important;
        }
        button, .btn, input, select, textarea {
            max-width: 100% !important;
        }
        .wizard-step {
            flex-shrink: 0 !important;
            flex-grow: 0 !important;
            flex-direction: row !important;
            display: flex !important;
            align-items: center !important;
            white-space: nowrap !important;
        }
        .wizard-label {
            white-space: nowrap !important;
        }
        .wizard-content {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: visible !important;
            overflow-y: visible !important;
        }
        .wizard-step.active {
            z-index: 10;
        }
        .origem-btn, .tipo-btn, .tipo-aposta-btn, .premio-btn, .tipo-valor-btn {
            max-width: 100% !important;
            word-wrap: break-word !important;
            white-space: normal !important;
        }
        .grid-cols-2 {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        .grid-cols-3 {
            grid-template-columns: repeat(3, 1fr) !important;
        }
        .grid-cols-4 {
            grid-template-columns: repeat(4, 1fr) !important;
        }
        .grid-cols-5 {
            grid-template-columns: repeat(5, 1fr) !important;
        }
        .grid-cols-7 {
            grid-template-columns: repeat(7, 1fr) !important;
        }
        @media (max-width: 768px) {
            .grid-cols-2, .grid-cols-3, .grid-cols-4, .grid-cols-5, .grid-cols-7 {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }
        @media (max-width: 640px) {
            .grid-cols-2, .grid-cols-3, .grid-cols-4, .grid-cols-5, .grid-cols-7 {
                grid-template-columns: 1fr !important;
            }
        }
        .wizard-line {
            min-width: 20px !important;
        }
        .wizard-step {
            min-width: fit-content !important;
        }
        .mb-8 > .flex {
            min-width: 0 !important;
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
<div class="min-h-screen" style="background-color: {{ $custom['background_geral'] ?? '#002008' }}; width: 100%; max-width: 100%; overflow-x: hidden;">
    <!-- Header Simples -->
    <header class="w-full py-4 px-4 sm:px-6 lg:px-8" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-bottom: 2px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
        <div class="max-w-7xl mx-auto flex items-center justify-center">
            <!-- Logo (clicável) -->
            <a href="{{ url('/') }}" class="flex items-center cursor-pointer hover:opacity-80 transition-opacity">
                @php
                    $settings = \Helper::getSetting();
                @endphp
                @if(!empty($settings['software_logo_white']) && is_string($settings['software_logo_white']))
                    <img src="{{ asset('storage/'. $settings['software_logo_white']) }}" alt="Logo" class="h-10 sm:h-12">
                @elseif(!empty($settings['software_logo_black']) && is_string($settings['software_logo_black']))
                    <img src="{{ asset('storage/'. $settings['software_logo_black']) }}" alt="Logo" class="h-10 sm:h-12">
                @else
                    <span class="text-xl font-bold text-white">{{ $settings['software_name'] ?? 'Logo' }}</span>
                @endif
            </a>
        </div>
    </header>

    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto" style="width: 100%; max-width: 100%;">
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
            <div class="flex space-x-2 rounded-t-lg overflow-hidden shadow-lg" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border: 2px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }}; border-bottom: none;">
                <button 
                    onclick="showTab('resultados')" 
                    id="tab-resultados"
                    class="flex-1 px-6 py-4 font-bold text-lg transition-all tab-button active"
                    style="background-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: #000; border: none;"
                >
                    📊 Resultados
                </button>
                <button 
                    onclick="showTab('apostar')" 
                    id="tab-apostar"
                    class="flex-1 px-6 py-4 font-bold text-lg transition-all tab-button"
                    style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; border: none;"
                >
                    🎲 Apostar
                </button>
            </div>
        </div>

        <!-- Seção: Resultados -->
        <div id="section-resultados" class="tab-content">

        <!-- Filtro de Data -->
        <div class="mb-6">
            <form method="GET" action="{{ url('/games/jogo-do-bicho') }}" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label for="data" class="block text-sm font-medium mb-2 text-white">
                        📅 Filtrar por Data
                    </label>
                    <input 
                        type="date" 
                        id="data" 
                        name="data" 
                        value="{{ $dataFiltro }}"
                        class="w-full px-4 py-2 rounded-lg border input-field text-white"
                        onchange="this.form.submit()"
                        style="color-scheme: white;"
                    >
                </div>
                <div>
                    <button 
                        type="button"
                        onclick="window.location.href='{{ url('/games/jogo-do-bicho') }}?data={{ $dataHoje }}'"
                        class="px-4 py-2 rounded-lg font-medium transition-colors btn-primary"
                    >
                        Hoje
                    </button>
                </div>
            </form>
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
                                <a href="{{ url('/games/jogo-do-bicho') }}?data={{ $data['value'] }}" 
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
        <div id="section-apostar" class="tab-content hidden" style="width: 100%; max-width: 100%; overflow-x: visible;">
            <div class="rounded-lg overflow-hidden shadow-lg card p-6" style="width: 100%; max-width: 100%; overflow-x: visible;">
                <h2 class="text-2xl font-bold mb-4 text-white">Fazer Aposta</h2>

                <form id="aposta-form" class="space-y-6">
                    @csrf

                    <!-- NOVO: Origem da Aposta (vem antes de tudo) -->
                    <div class="wizard-content">
                        <h3 class="text-xl font-bold mb-4 text-white">Origem da Aposta</h3>
                        <p class="text-sm mb-6 text-gray-400">
                            Escolha de onde é a aposta. Esta informação aparece no comprovante.
                        </p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3" style="width: 100%;">
                            @php
                                $origens = [
                                    'Rio/Federal',
                                    'Maluquinha',
                                    'Bahia',
                                    'Lotece/Lotep',
                                    'Sao Paulo',
                                    'Capital',
                                    'Nacional',
                                    'Look/Goias',
                                ];
                            @endphp
                            @foreach ($origens as $origem)
                                <button type="button" onclick="selectOrigem('{{ $origem }}', this)" class="origem-btn px-4 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                    {{ $origem }}
                                </button>
                            @endforeach
                        </div>
                        <input type="hidden" id="origem" name="origem" required>
                    </div>
                    
                    <!-- Tipo de Sorteio -->
                    <div>
                        <h3 class="text-xl font-bold mb-4 text-white">Tipo de Sorteio</h3>
                        <p class="text-sm mb-6 text-gray-400">
                            ⏰ O horário será definido automaticamente conforme o tipo de sorteio selecionado
                        </p>
                        
                        <div>
                            <label class="block text-lg font-bold mb-4 text-white">
                                🎯 Tipo de Sorteio
                            </label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3" style="width: 100%;">
                            <button type="button" onclick="selectTipo('PPT', this)" class="tipo-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                PPT
                            </button>
                            <button type="button" onclick="selectTipo('PTM', this)" class="tipo-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                PTM
                            </button>
                            <button type="button" onclick="selectTipo('PT', this)" class="tipo-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                PT
                            </button>
                            <button type="button" onclick="selectTipo('PTV', this)" class="tipo-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                PTV
                            </button>
                            <button type="button" onclick="selectTipo('PTN', this)" class="tipo-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                PTN
                            </button>
                            <button type="button" onclick="selectTipo('FEDERAL', this)" class="tipo-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                FEDERAL
                            </button>
                            <button type="button" onclick="selectTipo('CORUJA', this)" class="tipo-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                CORUJA
                            </button>
                        </div>
                            <input type="hidden" id="tipo_sorteio" name="tipo_sorteio" required>
                            <input type="hidden" id="horario" name="horario" required>
                            <input type="hidden" id="hora_sorteio" name="hora_sorteio">
                            
                            <!-- Campo de Data do Sorteio -->
                            <div class="mt-4">
                                <label for="data_sorteio_input" class="block text-sm font-medium mb-2 text-white">
                                    📅 Data do Sorteio
                                </label>
                                <input 
                                    type="date" 
                                    id="data_sorteio_input" 
                                    name="data_sorteio_input"
                                    value="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"
                                    min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"
                                    max="{{ \Carbon\Carbon::today()->addDays(7)->format('Y-m-d') }}"
                                    class="w-full px-4 py-2 rounded-lg border input-field text-white"
                                    style="color-scheme: dark; color: white !important;"
                                    onchange="atualizarDataSorteio()"
                                >
                                <input type="hidden" id="data_sorteio" name="data_sorteio" value="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
                            </div>
                            
                            <!-- Mostra o horário selecionado -->
                            <div id="horario-selecionado" class="mt-4 p-4 rounded-lg hidden" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border: 2px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                <p class="text-sm text-white">
                                    <strong class="text-white">⏰ Horário:</strong> <span id="horario-texto" class="text-white font-bold">-</span>
                                </p>
                            </div>
                        </div>
                        
                    </div>

                    <!-- PASSO 2: Tipo de Aposta -->
                    <div>
                        <h3 class="text-xl font-bold mb-4 text-white">Passo 2: Tipo de Aposta</h3>
                        
                        <div>
                            <label class="block text-lg font-bold mb-4 text-white">
                                🎲 Tipo de Aposta
                            </label>
                        
                        <!-- Apostas Simples -->
                        <div class="mb-4">
                            <p class="text-sm font-semibold mb-2 text-gray-300">Apostas Simples:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <button type="button" onclick="selectTipoAposta('UNIDADE', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Último dígito">
                                    UNIDADE
                                </button>
                                <button type="button" onclick="selectTipoAposta('DEZENA', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Dois últimos dígitos">
                                    DEZENA
                                </button>
                                <button type="button" onclick="selectTipoAposta('DEZENA ESQ', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Dois primeiros dígitos da milhar">
                                    DEZENA ESQ
                                </button>
                                <button type="button" onclick="selectTipoAposta('DEZENA MEIO', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Dígitos centrais da milhar">
                                    DEZENA MEIO
                                </button>
                            </div>
                        </div>

                        <!-- Centena -->
                        <div class="mb-4">
                            <p class="text-sm font-semibold mb-2 text-gray-300">Centena:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                                <button type="button" onclick="selectTipoAposta('CENTENA', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Três últimos dígitos">
                                    CENTENA
                                </button>
                                <button type="button" onclick="selectTipoAposta('CENTENA INV', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Permutações dos três dígitos">
                                    CENTENA INV
                                </button>
                                <button type="button" onclick="selectTipoAposta('CENTENA 3X', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Validação em múltiplas posições">
                                    CENTENA 3X
                                </button>
                                <button type="button" onclick="selectTipoAposta('CENTENA ESQ', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Três primeiros dígitos da milhar">
                                    CENTENA ESQ
                                </button>
                                <button type="button" onclick="selectTipoAposta('CENTENA INV ESQ', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Permutações da centena esquerda">
                                    CENTENA INV ESQ
                                </button>
                            </div>
                        </div>

                        <!-- Milhar -->
                        <div class="mb-4">
                            <p class="text-sm font-semibold mb-2 text-gray-300">Milhar:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <button type="button" onclick="selectTipoAposta('MILHAR', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Quatro dígitos exatos">
                                    MILHAR
                                </button>
                                <button type="button" onclick="selectTipoAposta('MILHAR INV', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Permutações dos quatro dígitos">
                                    MILHAR INV
                                </button>
                                <button type="button" onclick="selectTipoAposta('MILHAR E CT', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Vale milhar ou centena">
                                    MILHAR E CT
                                </button>
                            </div>
                        </div>

                        <!-- Duque de Dezena -->
                        <div class="mb-4">
                            <p class="text-sm font-semibold mb-2 text-gray-300">Duque de Dezena:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <button type="button" onclick="selectTipoAposta('DUQUE DEZ', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Acertar duas dezenas entre os resultados">
                                    DUQUE DEZ
                                </button>
                                <button type="button" onclick="selectTipoAposta('DUQUE DEZ ESQ', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Usando dezenas da esquerda">
                                    DUQUE DEZ ESQ
                                </button>
                                <button type="button" onclick="selectTipoAposta('DUQUE DEZ MEIO', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Usando dezenas do meio">
                                    DUQUE DEZ MEIO
                                </button>
                            </div>
                        </div>

                        <!-- Terno de Dezena -->
                        <div class="mb-4">
                            <p class="text-sm font-semibold mb-2 text-gray-300">Terno de Dezena:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <button type="button" onclick="selectTipoAposta('TERNO DEZ SECO', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Exatamente três dezenas">
                                    TERNO DEZ SECO
                                </button>
                                <button type="button" onclick="selectTipoAposta('TERNO DEZ SECO ESQ', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Três dezenas da esquerda">
                                    TERNO DEZ SECO ESQ
                                </button>
                                <button type="button" onclick="selectTipoAposta('TERNO DEZ SECO MEIO', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Três dezenas do meio">
                                    TERNO DEZ SECO MEIO
                                </button>
                                <button type="button" onclick="selectTipoAposta('TERNO DEZ', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Três dezenas entre resultados">
                                    TERNO DEZ
                                </button>
                                <button type="button" onclick="selectTipoAposta('TERNO DEZ ESQ', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Usando dezenas da esquerda">
                                    TERNO DEZ ESQ
                                </button>
                                <button type="button" onclick="selectTipoAposta('TERNO DEZ MEIO', this)" class="tipo-aposta-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Usando dezenas do meio">
                                    TERNO DEZ MEIO
                                </button>
                            </div>
                        </div>

                            <input type="hidden" id="tipo_aposta" name="tipo_aposta" required>
                        </div>
                        
                    </div>

                    <!-- Prêmio/Posição -->
                    <div>
                        <h3 class="text-xl font-bold mb-4 text-white">Prêmio/Posição</h3>
                        
                        <div>
                            <label class="block text-lg font-bold mb-4 text-white">
                                🏆 Prêmio/Posição
                            </label>
                        
                        <!-- Posições Exatas -->
                        <div class="mb-4">
                            <p class="text-sm font-semibold mb-2 text-gray-300">Posições Exatas:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-7 gap-3">
                                <button type="button" onclick="selectPremio('1 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Acerta somente se o número sair no 1º">
                                    1 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('2 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Vale apenas no 2º">
                                    2 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('3 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Apenas no 3º">
                                    3 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('4 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Apenas no 4º">
                                    4 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('5 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Apenas no 5º">
                                    5 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('6 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Apenas no 6º">
                                    6 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('7 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Apenas no 7º">
                                    7 PRÊMIO
                                </button>
                            </div>
                        </div>

                        <!-- Frações -->
                        <div class="mb-4">
                            <p class="text-sm font-semibold mb-2 text-gray-300">Frações (Intervalos):</p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <button type="button" onclick="selectPremio('1/2 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Acerta se sair entre 1º e 2º">
                                    1/2 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('1/3 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Acerta se sair entre 1º e 3º">
                                    1/3 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('1/4 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Acerta entre 1º e 4º">
                                    1/4 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('1/5 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Acerta entre 1º e 5º">
                                    1/5 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('1/6 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Acerta entre 1º e 6º">
                                    1/6 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('1/7 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Acerta entre 1º e 7º">
                                    1/7 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('2/3 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Acerta entre 2º e 3º">
                                    2/3 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('2/4 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Entre 2º e 4º">
                                    2/4 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('2/5 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Entre 2º e 5º">
                                    2/5 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('2/6 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Entre 2º e 6º">
                                    2/6 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('2/7 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Entre 2º e 7º">
                                    2/7 PRÊMIO
                                </button>
                                <button type="button" onclick="selectPremio('3/3 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Apenas o 3º prêmio">
                                    3/3 PRÊMIO
                                </button>
                            </div>
                        </div>

                        <!-- Casos Especiais -->
                        <div class="mb-4">
                            <p class="text-sm font-semibold mb-2 text-gray-300">Casos Especiais:</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <button type="button" onclick="selectPremio('1 e 1/5 PRÊMIO', this)" class="premio-btn px-3 py-3 rounded-lg font-bold text-sm transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};" title="Combinação: paga algo no 1º e também entre 2º e 5º">
                                    1 e 1/5 PRÊMIO
                                </button>
                            </div>
                        </div>

                            <input type="hidden" id="premio" name="premio" required>
                        </div>
                        
                    </div>

                    <!-- Números da Aposta -->
                    <div>
                        <h3 class="text-xl font-bold mb-4 text-white">Números da Aposta</h3>
                        
                        <label class="block text-sm font-bold mb-2 text-white">
                            🔢 Digite os números
                        </label>
                        <p id="numero-help" class="text-xs mb-3 text-gray-400">
                            Selecione o tipo de aposta para ver as instruções. Se digitar 1 a 9, formataremos para 01, 02, etc.; de 10 a 99 entram direto.
                        </p>
                        
                        <textarea
                            id="numeros-input"
                            name="numeros"
                            rows="4"
                            class="w-full px-4 py-3 rounded-lg border input-field text-white text-base"
                            placeholder="Digite o número conforme o tipo de aposta&#10;&#10;Você pode adicionar múltiplos números, um por linha ou separados por vírgula."
                        ></textarea>
                        
                        <p id="numero-error" class="text-xs text-red-400 mt-2 hidden"></p>
                        
                        <div id="numeros-preview" class="mt-3 p-3 rounded-lg hidden" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border: 1px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                            <p class="text-xs text-gray-300 mb-2">Números incluídos:</p>
                            <div id="numeros-list" class="flex flex-wrap gap-2"></div>
                        </div>
                    </div>

                    <!-- Valor da Aposta -->
                    <div>
                        <h3 class="text-xl font-bold mb-4 text-white">Valor da Aposta</h3>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold mb-3 text-white">
                                💰 Como deseja aplicar o valor?
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <button type="button" onclick="selectTipoValor('por_numero', this)" class="tipo-valor-btn px-6 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                    💵 Por Número
                                    <p class="text-xs mt-1 font-normal text-gray-400">O valor será aplicado a cada número</p>
                                </button>
                                <button type="button" onclick="selectTipoValor('total', this)" class="tipo-valor-btn px-6 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                    💰 Total
                                    <p class="text-xs mt-1 font-normal text-gray-400">O valor será dividido entre todos os números</p>
                                </button>
                            </div>
                            <input type="hidden" id="tipo_valor" name="tipo_valor" value="por_numero">
                        </div>
                        
                        <div class="mb-6">
                            <label for="valor" class="block text-sm font-bold mb-2 text-white">
                                💰 Valor da Aposta (R$)
                            </label>
                            <input 
                                type="number" 
                                id="valor" 
                                name="valor"
                                step="0.01"
                                min="0.01"
                                placeholder="0.00"
                                class="w-full px-4 py-3 rounded-lg border input-field text-white text-lg"
                                required
                            >
                            <div id="valor-resumo" class="mt-3 p-3 rounded-lg hidden" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }};">
                                <p class="text-sm text-white" id="valor-info"></p>
                                <p class="text-sm text-green-300 mt-1 hidden" id="ganho-info"></p>
                            </div>
                        </div>
                        
                        <div class="flex justify-between mt-6">
                            <button type="button" onclick="prevStep(3)" class="px-6 py-3 rounded-lg font-medium transition-colors" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; border: 2px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                ← Voltar
                            </button>
                    </div>

                    <!-- Resumo da Aposta -->
                    <div>
                        <h3 class="text-xl font-bold mb-4 text-white">Resumo da Aposta</h3>
                        
                        <div class="mb-6 p-6 rounded-lg" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border: 2px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">📅 Data do Sorteio:</span>
                                    <span class="text-white font-bold" id="resumo-data-sorteio">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">⏰ Horário:</span>
                                    <span class="text-white font-bold" id="resumo-horario">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">🏁 Origem:</span>
                                    <span class="text-white font-bold" id="resumo-origem">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">🎯 Tipo de Sorteio:</span>
                                    <span class="text-white font-bold" id="resumo-tipo-sorteio">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">🎲 Tipo de Aposta:</span>
                                    <span class="text-white font-bold" id="resumo-tipo-aposta">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">🏆 Prêmio:</span>
                                    <span class="text-white font-bold" id="resumo-premio">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">🔢 Números:</span>
                                    <span class="text-white font-bold" id="resumo-numeros">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">💰 Tipo de Valor:</span>
                                    <span class="text-white font-bold" id="resumo-tipo-valor">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">🏅 Ganho Potencial:</span>
                                    <span class="text-white font-bold" id="resumo-ganho">-</span>
                                </div>
                                <div class="flex justify-between border-t pt-3 mt-3" style="border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                    <span class="text-lg font-bold text-white">💵 Valor Total:</span>
                                    <span class="text-lg font-bold text-white" id="resumo-valor-total">R$ 0,00</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end mt-6">
                            <button 
                                type="submit"
                                class="px-8 py-3 rounded-lg font-bold text-lg transition-colors btn-primary"
                            >
                                ✅ Confirmar Aposta
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Informações -->
                <div class="mt-6 p-4 rounded-lg" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }};">
                    <h3 class="text-sm font-bold mb-2 text-white">Como Funciona:</h3>
                    <ul class="text-xs space-y-1 text-gray-400">
                        <li>• Escolha o horário e tipo de sorteio</li>
                        <li>• Selecione o tipo de aposta (Unidade, Dezena, Centena, Milhar, Duque ou Terno)</li>
                        <li>• Escolha o prêmio/posição (posição exata ou intervalo)</li>
                        <li>• Digite o número conforme o tipo de aposta selecionado</li>
                        <li>• Defina o valor da aposta</li>
                        <li>• Confirme sua aposta</li>
                    </ul>
                </div>

                <!-- Documento Explicativo -->
                <div class="mt-4 p-4 rounded-lg" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }};">
                    <h3 class="text-sm font-bold mb-2 text-white">📘 Documento Explicativo (valores ilustrativos)</h3>
                    <p class="text-xs text-gray-300 mb-2">Resumo rápido de modalidades e multiplicadores usados para simular ganhos.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-gray-300">
                        <div>
                            <p class="font-semibold text-white mb-1">Tipos de Aposta</p>
                            <ul class="space-y-1 list-disc list-inside">
                                <li>Apostas Simples: Unidade, Dezena, Dezena Esq., Dezena Meio</li>
                                <li>Centena: normal, invertida, 3x, esquerda</li>
                                <li>Milhar: normal, invertida, milhar+centena</li>
                                <li>Duque de Dezena: normal, esquerda, meio</li>
                                <li>Terno de Dezena: seco, esquerda, meio, geral</li>
                                <li>Prêmio/Posição: 1º ao 7º + frações (1/2, 1/3...)</li>
                            </ul>
                        </div>
                        <div>
                            <p class="font-semibold text-white mb-1">Tabela de Multiplicadores</p>
                            <ul class="space-y-1 list-disc list-inside">
                                <li>Unidade: x8 | Dezena: x80 | Centena: x800 | Milhar: x8000</li>
                                <li>Duque Dez: x300 | Terno Dez Seco: x10.000 | Terno Dez: x5.000</li>
                                <li>Exemplo: R$50 em Dezena (x80) ⇒ R$4.000 por acerto</li>
                                <li>Frações (ex.: 1/2) pagam percentuais do prêmio da modalidade.</li>
                            </ul>
                        </div>
                    </div>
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
            button.style.backgroundColor = '{{ $custom["card_color"] ?? "#1e2319" }}';
            button.style.color = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        });
        
        // Mostra a seção selecionada
        document.getElementById('section-' + tabName).classList.remove('hidden');
        
        // Ativa o botão selecionado
        const activeButton = document.getElementById('tab-' + tabName);
        activeButton.style.backgroundColor = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        activeButton.style.color = '#000';
    }

    function selectOrigem(origem, element) {
        document.getElementById('origem').value = origem;
        document.querySelectorAll('.origem-btn').forEach(btn => {
            btn.style.backgroundColor = '{{ $custom["card_color"] ?? "#1e2319" }}';
            btn.style.color = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        });
        element.style.backgroundColor = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        element.style.color = '#000';
        atualizarResumo();
    }

    // Mapeamento de tipo de sorteio para horário
    const horariosPorTipo = {
        'PPT': '09:00',
        'PTM': '11:00',
        'PT': '14:00',
        'PTV': '16:00',
        'PTN': '18:00',
        'FEDERAL': '20:00',
        'CORUJA': '21:00'
    };

    // Seleção de tipo (define horário automaticamente)
    function selectTipo(tipo, element) {
        document.getElementById('tipo_sorteio').value = tipo;
        
        // Define o horário automaticamente
        const horario = horariosPorTipo[tipo] || '';
        document.getElementById('horario').value = horario;
        
        // Mostra o horário selecionado
        const horarioDiv = document.getElementById('horario-selecionado');
        const horarioTexto = document.getElementById('horario-texto');
        if (horario) {
            horarioDiv.classList.remove('hidden');
            horarioTexto.textContent = horario + 'h';
        } else {
            horarioDiv.classList.add('hidden');
        }
        
        // Atualiza visual dos botões
        document.querySelectorAll('.tipo-btn').forEach(btn => {
            btn.style.backgroundColor = '{{ $custom["card_color"] ?? "#1e2319" }}';
            btn.style.color = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        });
        element.style.backgroundColor = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        element.style.color = '#000';
    }

    // Seleção de tipo de aposta
    function selectTipoAposta(tipo, element) {
        document.getElementById('tipo_aposta').value = tipo;
        document.querySelectorAll('.tipo-aposta-btn').forEach(btn => {
            btn.style.backgroundColor = '{{ $custom["card_color"] ?? "#1e2319" }}';
            btn.style.color = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        });
        if (element) {
            element.style.backgroundColor = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
            element.style.color = '#000';
        } else {
            const btn = document.querySelector('.tipo-aposta-btn[data-tipo-aposta="' + tipo + '"]');
            if (btn) {
                btn.style.backgroundColor = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
                btn.style.color = '#000';
            }
        }
        
        // Atualiza o placeholder e ajuda do campo número (no passo 4)
        const numeroInput = document.getElementById('numeros-input');
        const numeroHelp = document.getElementById('numero-help');
        
        const tiposAposta = {
            'UNIDADE': { placeholder: 'Ex: 1 (último dígito)', help: 'Digite um único dígito (0-9)' },
            'DEZENA': { placeholder: 'Ex: 23 (dois últimos dígitos)', help: 'Digite dois dígitos (00-99)' },
            'DEZENA ESQ': { placeholder: 'Ex: 61 (dois primeiros dígitos)', help: 'Digite dois dígitos da esquerda da milhar' },
            'DEZENA MEIO': { placeholder: 'Ex: 10 (dígitos centrais)', help: 'Digite dois dígitos centrais da milhar' },
            'CENTENA': { placeholder: 'Ex: 201 (três últimos dígitos)', help: 'Digite três dígitos (000-999)' },
            'CENTENA INV': { placeholder: 'Ex: 201 (permutações)', help: 'Digite três dígitos (permutações válidas)' },
            'CENTENA 3X': { placeholder: 'Ex: 201 (múltiplas posições)', help: 'Digite três dígitos (validação em múltiplas posições)' },
            'CENTENA ESQ': { placeholder: 'Ex: 610 (três primeiros)', help: 'Digite três primeiros dígitos da milhar' },
            'CENTENA INV ESQ': { placeholder: 'Ex: 610 (permutações esquerda)', help: 'Digite três dígitos da esquerda (permutações)' },
            'MILHAR': { placeholder: 'Ex: 6102 (quatro dígitos exatos)', help: 'Digite quatro dígitos exatos (0000-9999)' },
            'MILHAR INV': { placeholder: 'Ex: 6102 (permutações)', help: 'Digite quatro dígitos (permutações válidas)' },
            'MILHAR E CT': { placeholder: 'Ex: 6102 (milhar ou centena)', help: 'Digite quatro dígitos (vale milhar ou centena)' },
            'DUQUE DEZ': { placeholder: 'Ex: 23,45 (duas dezenas)', help: 'Digite duas dezenas separadas por vírgula (ex: 23,45)' },
            'DUQUE DEZ ESQ': { placeholder: 'Ex: 61,48 (dezenas esquerda)', help: 'Digite duas dezenas da esquerda separadas por vírgula' },
            'DUQUE DEZ MEIO': { placeholder: 'Ex: 10,22 (dezenas meio)', help: 'Digite duas dezenas do meio separadas por vírgula' },
            'TERNO DEZ SECO': { placeholder: 'Ex: 23,45,18 (três dezenas)', help: 'Digite exatamente três dezenas separadas por vírgula' },
            'TERNO DEZ SECO ESQ': { placeholder: 'Ex: 61,48,91 (esquerda)', help: 'Digite três dezenas da esquerda separadas por vírgula' },
            'TERNO DEZ SECO MEIO': { placeholder: 'Ex: 10,22,71 (meio)', help: 'Digite três dezenas do meio separadas por vírgula' },
            'TERNO DEZ': { placeholder: 'Ex: 23,45,18 (entre resultados)', help: 'Digite três dezenas separadas por vírgula' },
            'TERNO DEZ ESQ': { placeholder: 'Ex: 61,48,91 (esquerda)', help: 'Digite três dezenas da esquerda separadas por vírgula' },
            'TERNO DEZ MEIO': { placeholder: 'Ex: 10,22,71 (meio)', help: 'Digite três dezenas do meio separadas por vírgula' }
        };
        
        if (tiposAposta[tipo]) {
            if (numeroInput) {
                numeroInput.placeholder = tiposAposta[tipo].placeholder + '\n\nVocê pode adicionar múltiplos números, um por linha ou separados por vírgula.';
            }
            if (numeroHelp) {
                numeroHelp.textContent = tiposAposta[tipo].help + ' | Você pode adicionar múltiplos números para a mesma aposta.';
            }
        } else {
            if (numeroInput) {
                numeroInput.placeholder = 'Digite o número conforme o tipo de aposta\n\nVocê pode adicionar múltiplos números, um por linha ou separados por vírgula.';
            }
            if (numeroHelp) {
                numeroHelp.textContent = 'Selecione o tipo de aposta para ver as instruções';
            }
        }

        atualizarValorResumo();
        atualizarGanhoPotencial();
        atualizarResumo();
    }

    // Seleção de prêmio
    function selectPremio(premio, element) {
        document.getElementById('premio').value = premio;
        document.querySelectorAll('.premio-btn').forEach(btn => {
            btn.style.backgroundColor = '{{ $custom["card_color"] ?? "#1e2319" }}';
            btn.style.color = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        });
        element.style.backgroundColor = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        element.style.color = '#000';

        atualizarResumo();
    }

    // ========== WIZARD FUNCTIONS ==========
    let currentStep = 1;
    let numerosArray = [];

    function nextStep(step) {
        // Validação antes de avançar
        if (currentStep === 1) {
            if (!document.getElementById('tipo_sorteio').value) {
                alert('Por favor, selecione o tipo de sorteio!');
                return;
            }
        } else if (currentStep === 2) {
            if (!document.getElementById('tipo_aposta').value) {
                alert('Por favor, selecione o tipo de aposta!');
                return;
            }
        } else if (currentStep === 3) {
            if (!document.getElementById('premio').value) {
                alert('Por favor, selecione o prêmio!');
                return;
            }
        } else if (currentStep === 4) {
            if (!document.getElementById('valor').value || parseFloat(document.getElementById('valor').value) <= 0) {
                alert('Por favor, informe um valor válido!');
                return;
            }
            atualizarResumo();
        }

        // Esconde passo atual
        document.getElementById('step-' + currentStep).classList.add('hidden');
        document.getElementById('wizard-step-' + currentStep).classList.remove('active');
        
        // Mostra próximo passo
        currentStep = step;
        document.getElementById('step-' + currentStep).classList.remove('hidden');
        document.getElementById('wizard-step-' + currentStep).classList.add('active');
    }

    function prevStep(step) {
        // Esconde passo atual
        document.getElementById('step-' + currentStep).classList.add('hidden');
        document.getElementById('wizard-step-' + currentStep).classList.remove('active');
        
        // Mostra passo anterior
        currentStep = step;
        document.getElementById('step-' + currentStep).classList.remove('hidden');
        document.getElementById('wizard-step-' + currentStep).classList.add('active');
    }

    // Regras de validação por tipo de aposta
    const regrasNumerosPorTipo = {
        'UNIDADE': { digitos: [1], range: { min: 0, max: 9 } },
        'DEZENA': { digitos: [2], range: { min: 1, max: 99 }, padTo: 2 },
        'DEZENA ESQ': { digitos: [2], range: { min: 1, max: 99 }, padTo: 2 },
        'DEZENA MEIO': { digitos: [2], range: { min: 1, max: 99 }, padTo: 2 },
        'CENTENA': { digitos: [3], range: { min: 0, max: 999 } },
        'CENTENA INV': { digitos: [3], range: { min: 0, max: 999 } },
        'CENTENA 3X': { digitos: [3], range: { min: 0, max: 999 } },
        'CENTENA ESQ': { digitos: [3], range: { min: 0, max: 999 } },
        'CENTENA INV ESQ': { digitos: [3], range: { min: 0, max: 999 } },
        'MILHAR': { digitos: [4], range: { min: 0, max: 9999 } },
        'MILHAR INV': { digitos: [4], range: { min: 0, max: 9999 } },
        'MILHAR E CT': { digitos: [4], range: { min: 0, max: 9999 } },
        'DUQUE DEZ': { digitos: [2], quantidade: 2, range: { min: 1, max: 99 }, padTo: 2 },
        'DUQUE DEZ ESQ': { digitos: [2], quantidade: 2, range: { min: 1, max: 99 }, padTo: 2 },
        'DUQUE DEZ MEIO': { digitos: [2], quantidade: 2, range: { min: 1, max: 99 }, padTo: 2 },
        'TERNO DEZ SECO': { digitos: [2], quantidade: 3, range: { min: 1, max: 99 }, padTo: 2 },
        'TERNO DEZ SECO ESQ': { digitos: [2], quantidade: 3, range: { min: 1, max: 99 }, padTo: 2 },
        'TERNO DEZ SECO MEIO': { digitos: [2], quantidade: 3, range: { min: 1, max: 99 }, padTo: 2 },
        'TERNO DEZ': { digitos: [2], quantidade: 3, range: { min: 1, max: 99 }, padTo: 2 },
        'TERNO DEZ ESQ': { digitos: [2], quantidade: 3, range: { min: 1, max: 99 }, padTo: 2 },
        'TERNO DEZ MEIO': { digitos: [2], quantidade: 3, range: { min: 1, max: 99 }, padTo: 2 },
    };

    // Tabela de multiplicadores (valores ilustrativos/atualizados)
    const multiplicadores = {
        'UNIDADE': 8,
        'GRUPO': 20,
        'DEZENA': 80,
        'CENTENA': 800,
        'MILHAR': 8000,
        'DUQUE GP': 180,
        'TERNO GP': 1500,
        'QUADRA GP': 1000,
        'QUINA GP 8/5': 600,
        'SENA GP 10/6': 600,
        'DUQUE DEZ': 300,
        'TERNO DEZ SECO': 10000,
        'TERNO DEZ': 5000,
        'PALPITAO': 800,
        'PASSE VAI': 110,
        'PASSE VAI VEM': 55,
    };

    function getMultiplicador(tipoAposta) {
        return multiplicadores[tipoAposta] ?? null;
    }

    function validarNumerosPorTipo(tipo, numeros) {
        // Regra padrão: se o usuário ainda não escolheu tipo, validamos como dezena (01-99)
        const regraDefault = { digitos: [2], range: { min: 1, max: 99 }, padTo: 2 };
        const regra = regrasNumerosPorTipo[tipo] || regraDefault;

        const invalidos = [];
        const validos = [];

        numeros.forEach((n) => {
            // Converte para número inteiro para validar faixa
            const numeroInt = parseInt(n, 10);
            const dentroDaFaixa = !isNaN(numeroInt) && (!regra.range || (numeroInt >= regra.range.min && numeroInt <= regra.range.max));

            // Ajusta preenchimento se configurado (ex.: 1 -> 01 para dezena)
            const padded = regra.padTo ? numeroInt.toString().padStart(regra.padTo, '0') : n;

            const tamanhoOk = regra.digitos ? regra.digitos.includes(padded.length) : true;

            if (dentroDaFaixa && tamanhoOk) {
                validos.push(padded);
            } else {
                invalidos.push(n);
            }
        });

        let avisoQuantidade = '';
        if (regra.quantidade && validos.length !== regra.quantidade) {
            avisoQuantidade = `Este tipo exige ${regra.quantidade} número(s) de ${regra.digitos[0]} dígitos.`;
        }

        return { validos, invalidos, avisoQuantidade };
    }

    function processarNumeros() {
        const numeroError = document.getElementById('numero-error');
        const inputEl = document.getElementById('numeros-input');
        if (!inputEl) return;

        const input = inputEl.value.trim();
        if (numeroError) {
            numeroError.classList.add('hidden');
            numeroError.textContent = '';
        }

        if (!input) {
            numerosArray = [];
            document.getElementById('numeros-preview').classList.add('hidden');
            atualizarValorResumo();
            atualizarResumo();
            return;
        }

        // Processa números separados por vírgula ou quebra de linha
        const brutos = input
            .split(/[,\n]/)
            .map(n => n.replace(/[^0-9]/g, '').trim())
            .filter(n => n.length > 0);

        // Define tipo automaticamente: se não houver tipo ou estiver em UNIDADE, e aparecerem números de 2+ dígitos, troca para DEZENA
        const temMaisDeUmDigito = brutos.some(n => n.length >= 2);
        const tipoAtual = document.getElementById('tipo_aposta').value;
        if ((!tipoAtual || tipoAtual === 'UNIDADE') && temMaisDeUmDigito) {
            selectTipoAposta('DEZENA', null);
        }

        // Valida conforme o tipo selecionado (default DEZENA)
        const tipoSelecionado = document.getElementById('tipo_aposta').value || 'DEZENA';
        const { validos, invalidos, avisoQuantidade } = validarNumerosPorTipo(tipoSelecionado, brutos);
        numerosArray = validos;

        if (numeroError && (invalidos.length > 0 || avisoQuantidade)) {
            const mensagens = [];
            if (invalidos.length > 0) {
                mensagens.push(`Ignoramos ${invalidos.length} número(s) inválido(s): ${invalidos.join(', ')}.`);
            }
            if (avisoQuantidade) {
                mensagens.push(avisoQuantidade);
            }
            numeroError.textContent = mensagens.join(' ');
            numeroError.classList.remove('hidden');
        }

        // Mostra preview
        const previewDiv = document.getElementById('numeros-preview');
        const listDiv = document.getElementById('numeros-list');
        
        if (numerosArray.length > 0) {
            previewDiv.classList.remove('hidden');
            listDiv.innerHTML = numerosArray.map((num, idx) => 
                `<span class="px-3 py-1 rounded-full text-sm font-bold" style="background-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: #000;">${num}</span>`
            ).join('');
        } else {
            previewDiv.classList.add('hidden');
        }

        atualizarValorResumo();
        atualizarResumo();
        atualizarGanhoPotencial();
    }

    function selectTipoValor(tipo, element) {
        document.getElementById('tipo_valor').value = tipo;
        document.querySelectorAll('.tipo-valor-btn').forEach(btn => {
            btn.style.backgroundColor = '{{ $custom["card_color"] ?? "#1e2319" }}';
            btn.style.color = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        });
        element.style.backgroundColor = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        element.style.color = '#000';
        
        atualizarValorResumo();
        atualizarGanhoPotencial();
    }

    function atualizarGanhoPotencial() {
        const ganhoInfo = document.getElementById('ganho-info');
        if (!ganhoInfo) return;

        const tipoAposta = document.getElementById('tipo_aposta').value || 'DEZENA';
        const mult = getMultiplicador(tipoAposta);
        const valor = parseFloat(document.getElementById('valor').value) || 0;
        const tipoValor = document.getElementById('tipo_valor').value;
        const qtd = numerosArray.length || 0;
        const resumoGanho = document.getElementById('resumo-ganho');

        if (!mult || valor <= 0 || qtd === 0) {
            ganhoInfo.classList.add('hidden');
            ganhoInfo.textContent = '';
            if (resumoGanho) resumoGanho.textContent = '-';
            return;
        }

        const valorPorNumero = tipoValor === 'por_numero' ? valor : (valor / qtd);
        const ganhoPorNumero = valorPorNumero * mult;

        ganhoInfo.textContent = `Ganho potencial por acerto (${tipoAposta}): R$ ${ganhoPorNumeroFixado(ganhoPorNumero)} (mult x${mult}).`;
        ganhoInfo.classList.remove('hidden');

        if (resumoGanho) {
            resumoGanho.textContent = `R$ ${ganhoPorNumeroFixado(ganhoPorNumero)}`;
        }
    }

    function ganhoPorNumeroFixado(valor) {
        return valor.toFixed(2);
    }

    function atualizarValorResumo() {
        const valor = parseFloat(document.getElementById('valor').value) || 0;
        const tipoValor = document.getElementById('tipo_valor').value;
        const resumoDiv = document.getElementById('valor-resumo');
        const infoDiv = document.getElementById('valor-info');
        
        if (valor > 0 && numerosArray.length > 0) {
            resumoDiv.classList.remove('hidden');
            
            if (tipoValor === 'por_numero') {
                const total = valor * numerosArray.length;
                infoDiv.innerHTML = `💰 <strong>R$ ${valor.toFixed(2)}</strong> por número × <strong>${numerosArray.length}</strong> números = <strong>R$ ${total.toFixed(2)}</strong> total`;
            } else {
                const porNumero = valor / numerosArray.length;
                infoDiv.innerHTML = `💰 <strong>R$ ${valor.toFixed(2)}</strong> total ÷ <strong>${numerosArray.length}</strong> números = <strong>R$ ${porNumero.toFixed(2)}</strong> por número`;
            }
        } else {
            resumoDiv.classList.add('hidden');
        }

        atualizarGanhoPotencial();
        atualizarResumo();
    }

    function atualizarDataSorteio() {
        const dataInput = document.getElementById('data_sorteio_input');
        const dataHidden = document.getElementById('data_sorteio');
        if (dataInput && dataHidden) {
            dataHidden.value = dataInput.value;
            atualizarResumo();
        }
    }

    function atualizarResumo() {
        // Formata e exibe a data do sorteio
        const dataSorteioInput = document.getElementById('data_sorteio');
        let dataSorteioFormatada = '-';
        if (dataSorteioInput && dataSorteioInput.value) {
            const data = new Date(dataSorteioInput.value + 'T00:00:00');
            dataSorteioFormatada = data.toLocaleDateString('pt-BR', { 
                day: '2-digit', 
                month: '2-digit', 
                year: 'numeric' 
            });
        }
        document.getElementById('resumo-data-sorteio').textContent = dataSorteioFormatada;
        
        const tipoSorteio = document.getElementById('tipo_sorteio').value;
        const horario = document.getElementById('horario').value || horariosPorTipo[tipoSorteio] || '-';
        document.getElementById('resumo-horario').textContent = horario;
        document.getElementById('resumo-origem').textContent = document.getElementById('origem').value || '-';
        document.getElementById('resumo-tipo-sorteio').textContent = tipoSorteio || '-';
        document.getElementById('resumo-tipo-aposta').textContent = document.getElementById('tipo_aposta').value || '-';
        document.getElementById('resumo-premio').textContent = document.getElementById('premio').value || '-';
        document.getElementById('resumo-numeros').textContent = numerosArray.length > 0 ? `${numerosArray.length} número(s)` : '-';
        
        const tipoValor = document.getElementById('tipo_valor').value;
        document.getElementById('resumo-tipo-valor').textContent = tipoValor === 'por_numero' ? 'Por Número' : 'Total';
        
        const valor = parseFloat(document.getElementById('valor').value) || 0;
        let valorTotal = 0;
        
        if (tipoValor === 'por_numero') {
            valorTotal = valor * numerosArray.length;
        } else {
            valorTotal = valor;
        }
        
        document.getElementById('resumo-valor-total').textContent = `R$ ${valorTotal.toFixed(2)}`;
    }

    // Event listeners
    document.getElementById('numeros-input').addEventListener('input', function() {
        processarNumeros();
    });

    document.getElementById('valor').addEventListener('input', function() {
        atualizarValorResumo();
    });

    // Default: se nenhum tipo selecionado, assume DEZENA (01-99) e aplica visual/hints
    document.addEventListener('DOMContentLoaded', function() {
        if (!document.getElementById('tipo_aposta').value) {
            selectTipoAposta('DEZENA', null);
        }
    });

    // Formulário de aposta
    document.getElementById('aposta-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Origem obrigatória
        const origem = document.getElementById('origem').value;
        if (!origem) {
            alert('Selecione a origem da aposta.');
            return;
        }

        // Validações finais
        if (numerosArray.length === 0) {
            alert('Por favor, adicione pelo menos um número!');
            nextStep(4);
            return;
        }
        
        const valor = parseFloat(document.getElementById('valor').value);
        if (!valor || valor <= 0) {
            alert('Por favor, informe um valor válido!');
            nextStep(5);
            return;
        }
        
        // Prepara dados para envio
        const tipoValor = document.getElementById('tipo_valor').value;
        const valorPorNumero = tipoValor === 'por_numero' ? valor : (valor / numerosArray.length);
        
        // Garante que o horário está definido (caso não tenha sido selecionado)
        const tipoSorteio = document.getElementById('tipo_sorteio').value;
        const horario = document.getElementById('horario').value || horariosPorTipo[tipoSorteio] || '';
        
        // Normaliza hora do sorteio para formato HH:MM:SS
        let horaSorteio = horario;
        if (horaSorteio && !horaSorteio.includes(':')) {
            horaSorteio = horaSorteio.padStart(2, '0') + ':00:00';
        } else if (horaSorteio && horaSorteio.split(':').length === 2) {
            horaSorteio = horaSorteio + ':00';
        }
        
        // Atualiza campo oculto de hora_sorteio
        document.getElementById('hora_sorteio').value = horaSorteio;
        
        const formData = {
            origem: origem,
            horario: horario,
            data_sorteio: document.getElementById('data_sorteio').value,
            hora_sorteio: horaSorteio,
            tipo_sorteio: tipoSorteio,
            tipo_aposta: document.getElementById('tipo_aposta').value,
            premio: document.getElementById('premio').value,
            numeros: numerosArray,
            tipo_valor: tipoValor,
            valor: valor,
            valor_por_numero: valorPorNumero,
            valor_total: tipoValor === 'por_numero' ? (valor * numerosArray.length) : valor
        };
        
        const token = localStorage.getItem('token') || sessionStorage.getItem('token');

        fetch('/api/bicho/apostas', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                ...(token ? { 'Authorization': 'Bearer ' + token } : {}),
                'Accept': 'application/json',
            },
            body: JSON.stringify(formData),
        })
        .then(async (resp) => {
            const data = await resp.json().catch(() => ({}));
            if (resp.status === 401) {
                alert('Você precisa estar logado para apostar.');
                return;
            }
            if (resp.status === 402) {
                const faltante = data.valor_necessario ? `Falta: R$ ${data.valor_necessario}` : '';
                const msg = data.error || 'Saldo insuficiente para realizar a aposta.';
                alert(`${msg}\n${faltante}\nVocê será redirecionado para depositar.`);
                window.location.href = data.redirect || '/profile/deposit';
                return;
            }
            if (!resp.ok) {
                const msg = data.error || 'Erro ao registrar aposta.';
                alert(msg);
                return;
            }

            const comp = data.comprovante;
            alert(
                'Aposta registrada!\n\n' +
                `Comprovante: ${comp.comprovante_code}\n` +
                `Origem: ${comp.origem}\n` +
                `Horário: ${comp.horario || formData.horario}\n` +
                `Tipo: ${comp.tipo_sorteio}\n` +
                `Aposta: ${comp.tipo_aposta}\n` +
                `Prêmio: ${comp.premio}\n` +
                `Números: ${comp.numeros.join(', ')}\n` +
                `Valor Total: R$ ${Number(comp.valor_total).toFixed(2)}`
            );
            document.getElementById('aposta-form').reset();
            numerosArray = [];
            document.getElementById('numeros-preview').classList.add('hidden');
            atualizarResumo();

            // Redireciona para a home após confirmar
            window.location.href = '/';
        })
        .catch(() => alert('Erro ao conectar. Tente novamente.'));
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
    .horario-btn:hover, .tipo-btn:hover, .tipo-aposta-btn:hover, .premio-btn:hover {
        opacity: 0.8;
        transform: scale(1.02);
    }
    
    /* Estilo para o ícone do calendário ficar branco - regra mais específica */
    #data_sorteio_input::-webkit-calendar-picker-indicator,
    input[type="date"].input-field::-webkit-calendar-picker-indicator,
    input[type="date"].text-white::-webkit-calendar-picker-indicator {
        filter: invert(1) brightness(1.8) contrast(1.3) !important;
        cursor: pointer;
        opacity: 1 !important;
        background: transparent !important;
    }
    
    #data_sorteio_input::-webkit-calendar-picker-indicator:hover,
    input[type="date"].input-field::-webkit-calendar-picker-indicator:hover {
        filter: invert(1) brightness(2.2) !important;
    }
    
    input[type="date"]::-webkit-inner-spin-button,
    input[type="date"]::-webkit-clear-button {
        filter: invert(1) brightness(1.5);
        opacity: 1;
    }
    
    /* Para Firefox */
    input[type="date"] {
        color-scheme: dark;
    }
    
    /* Estilo do campo de data para garantir texto branco - regra mais específica */
    #data_sorteio_input,
    #data_sorteio_input.input-field,
    input[type="date"]#data_sorteio_input {
        color: white !important;
        -webkit-text-fill-color: white !important;
    }
    
    #data_sorteio_input::-webkit-datetime-edit-text,
    #data_sorteio_input::-webkit-datetime-edit-month-field,
    #data_sorteio_input::-webkit-datetime-edit-day-field,
    #data_sorteio_input::-webkit-datetime-edit-year-field {
        color: white !important;
        -webkit-text-fill-color: white !important;
    }
    
    /* Fallback para outros inputs de data */
    input[type="date"].input-field,
    input[type="date"].text-white {
        color: white !important;
        -webkit-text-fill-color: white !important;
    }
    
    input[type="date"].input-field::-webkit-datetime-edit-text,
    input[type="date"].input-field::-webkit-datetime-edit-month-field,
    input[type="date"].input-field::-webkit-datetime-edit-day-field,
    input[type="date"].input-field::-webkit-datetime-edit-year-field {
        color: white !important;
        -webkit-text-fill-color: white !important;
    }
    
    /* Wizard Styles */
        .wizard-step {
            flex: 0 0 auto !important;
            display: inline-flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
        }
    .wizard-circle {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 12px;
        transition: all 0.3s;
        background-color: {{ $custom['card_color'] ?? '#1e2319' }};
        color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};
        border: 2px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }};
        flex-shrink: 0;
    }
    .wizard-step.active .wizard-circle {
        background-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};
        color: #000;
        transform: scale(1.1);
    }
    .wizard-label {
        font-size: 11px;
        color: #ffffff !important;
        opacity: 1;
        transition: opacity 0.3s;
        white-space: nowrap;
        margin-left: 4px;
    }
    .wizard-step.active .wizard-label {
        opacity: 1;
        font-weight: bold;
        color: #ffffff !important;
    }
        .wizard-line {
            flex: 0 0 auto !important;
            min-width: 15px !important;
            max-width: 25px !important;
            width: 20px !important;
            height: 2px;
            background-color: {{ $custom['card_color'] ?? '#1e2319' }};
            margin: 0 5px;
            position: relative;
            display: inline-block !important;
        }
        @media (max-width: 768px) {
            .wizard-line {
                min-width: 10px;
                max-width: 20px;
                margin: 0 5px;
            }
        }
    .wizard-content {
        animation: fadeIn 0.3s ease-in;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 640px) {
        .wizard-label {
            display: none;
        }
        .wizard-circle {
            width: 35px;
            height: 35px;
            font-size: 12px;
        }
        .wizard-line {
            margin: 0 5px;
        }
    }
</style>
</body>
</html>

