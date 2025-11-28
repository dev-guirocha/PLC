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
            <form method="GET" action="/games/jogo-do-bicho" class="flex flex-wrap gap-4 items-end">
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
                        onclick="window.location.href='/games/jogo-do-bicho?data={{ $dataHoje }}'"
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
                <h2 class="text-2xl font-bold mb-4 text-white">Fazer Aposta</h2>
                <p class="text-sm mb-6 text-white">
                    Escolha o horário, tipo de sorteio, tipo de aposta, prêmio e faça sua aposta
                </p>

                <form id="aposta-form" class="space-y-6">
                    @csrf
                    
                    <!-- Seleção de Horário -->
                    <div>
                        <label for="horario" class="block text-lg font-bold mb-4 text-white">
                            ⏰ Horário do Sorteio
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <button type="button" onclick="selectHorario('09:00', this)" class="horario-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                09:00
                            </button>
                            <button type="button" onclick="selectHorario('11:00', this)" class="horario-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                11:00
                            </button>
                            <button type="button" onclick="selectHorario('14:00', this)" class="horario-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                14:00
                            </button>
                            <button type="button" onclick="selectHorario('16:00', this)" class="horario-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                16:00
                            </button>
                            <button type="button" onclick="selectHorario('18:00', this)" class="horario-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                18:00
                            </button>
                            <button type="button" onclick="selectHorario('20:00', this)" class="horario-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                20:00
                            </button>
                            <button type="button" onclick="selectHorario('21:00', this)" class="horario-btn px-4 py-4 rounded-lg font-bold text-base transition-all border-2 shadow-md" style="background-color: {{ $custom['card_color'] ?? '#1e2319' }}; border-color: {{ $custom['ci-primary-color'] ?? '#03fc77' }}; color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};">
                                21:00
                            </button>
                        </div>
                        <input type="hidden" id="horario" name="horario" required>
                    </div>

                    <!-- Tipo de Sorteio -->
                    <div>
                        <label class="block text-lg font-bold mb-4 text-white">
                            🎯 Tipo de Sorteio
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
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
                    </div>

                    <!-- Tipo de Aposta -->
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

                    <!-- Prêmio/Posição -->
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

                    <!-- Número/Animal (dinâmico conforme tipo de aposta) -->
                    <div>
                        <label for="numero" class="block text-sm font-bold mb-2 text-white">
                            🔢 Número
                        </label>
                        <input 
                            type="text" 
                            id="numero" 
                            name="numero"
                            placeholder="Digite o número conforme o tipo de aposta"
                            class="w-full px-4 py-2 rounded-lg border input-field text-white"
                            required
                            maxlength="20"
                        >
                        <p class="text-xs mt-1 text-gray-400" id="numero-help">
                            Selecione o tipo de aposta para ver as instruções
                        </p>
                    </div>

                    <!-- Valor da Aposta -->
                    <div>
                        <label for="valor" class="block text-sm font-bold mb-2 text-white">
                            💰 Valor da Aposta (R$)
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
                        <li>• Selecione o tipo de aposta (Unidade, Dezena, Centena, Milhar, Duque ou Terno)</li>
                        <li>• Escolha o prêmio/posição (posição exata ou intervalo)</li>
                        <li>• Digite o número conforme o tipo de aposta selecionado</li>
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

    // Seleção de horário
    function selectHorario(horario, element) {
        document.getElementById('horario').value = horario;
        document.querySelectorAll('.horario-btn').forEach(btn => {
            btn.style.backgroundColor = '{{ $custom["card_color"] ?? "#1e2319" }}';
            btn.style.color = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        });
        element.style.backgroundColor = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        element.style.color = '#000';
    }

    // Seleção de tipo
    function selectTipo(tipo, element) {
        document.getElementById('tipo_sorteio').value = tipo;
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
        element.style.backgroundColor = '{{ $custom["ci-primary-color"] ?? "#03fc77" }}';
        element.style.color = '#000';
        
        // Atualiza o placeholder e ajuda do campo número
        const numeroInput = document.getElementById('numero');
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
            numeroInput.placeholder = tiposAposta[tipo].placeholder;
            numeroHelp.textContent = tiposAposta[tipo].help;
        } else {
            numeroInput.placeholder = 'Digite o número conforme o tipo de aposta';
            numeroHelp.textContent = 'Selecione o tipo de aposta para ver as instruções';
        }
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
    }

    // Formulário de aposta (placeholder - implementar lógica de backend)
    document.getElementById('aposta-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validações básicas
        const horario = document.getElementById('horario').value;
        const tipoSorteio = document.getElementById('tipo_sorteio').value;
        const tipoAposta = document.getElementById('tipo_aposta').value;
        const premio = document.getElementById('premio').value;
        const numero = document.getElementById('numero').value;
        const valor = document.getElementById('valor').value;
        
        if (!horario || !tipoSorteio || !tipoAposta || !premio || !numero || !valor) {
            alert('Por favor, preencha todos os campos obrigatórios!');
            return;
        }
        
        // Aqui você pode adicionar a lógica de envio para o backend
        const formData = {
            horario: horario,
            tipo_sorteio: tipoSorteio,
            tipo_aposta: tipoAposta,
            premio: premio,
            numero: numero,
            valor: valor
        };
        
        console.log('Dados da aposta:', formData);
        alert('Funcionalidade de aposta será implementada em breve!\n\nDados:\n' + JSON.stringify(formData, null, 2));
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
    
    /* Estilo para o ícone do calendário ficar branco */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }
    
    input[type="date"]::-webkit-inner-spin-button,
    input[type="date"]::-webkit-clear-button {
        filter: invert(1);
    }
</style>
</body>
</html>

