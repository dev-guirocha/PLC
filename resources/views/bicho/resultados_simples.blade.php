<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultados Bicho</title>
    <style>
        body { background: #1a1a1a; color: white; padding: 20px; font-family: Arial; }
        .card { background: #2a2a2a; padding: 20px; margin: 10px 0; border-radius: 8px; }
        h1 { color: #fff; }
        .debug { background: #333; padding: 15px; margin: 10px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Resultados do Jogo do Bicho</h1>
    
    <div class="debug">
        <h3>Debug Info:</h3>
        <p>Data filtrada: {{ $dataFiltro ?? 'N/A' }}</p>
        <p>Total encontrado: {{ $totalResultados ?? 0 }}</p>
        <p>Total geral no banco: {{ $totalGeral ?? 0 }}</p>
        @if(isset($erro))
            <p style="color: red;">ERRO: {{ $erro }}</p>
        @endif
    </div>

    @if(isset($resultados) && $resultados->isNotEmpty())
        <div class="card">
            <h2>Resultados Encontrados:</h2>
            @foreach($resultados as $grupo => $grupoResultados)
                @php
                    $primeiro = $grupoResultados->first();
                    $hora = is_string($primeiro->hora_resultado) ? $primeiro->hora_resultado : date('H:i', strtotime($primeiro->hora_resultado));
                @endphp
                <div style="margin: 20px 0; padding: 15px; background: #333; border-radius: 5px;">
                    <h3>{{ $hora }}h - {{ $primeiro->tipo_sorteio ?? 'SEM TIPO' }}</h3>
                    <table style="width: 100%; margin-top: 10px;">
                        <tr style="background: #444;">
                            <th style="padding: 10px; text-align: left;">Lugar</th>
                            <th style="padding: 10px; text-align: left;">Número</th>
                            <th style="padding: 10px; text-align: left;">Animal</th>
                        </tr>
                        @foreach($grupoResultados as $resultado)
                            @foreach($resultado->resultados as $res)
                                @if(!empty($res['numero']) && !empty($res['animal']))
                                    <tr>
                                        <td style="padding: 8px;">{{ $res['lugar'] }}º</td>
                                        <td style="padding: 8px;">{{ $res['numero'] }}</td>
                                        <td style="padding: 8px;">{{ $res['animal'] }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                    </table>
                </div>
            @endforeach
        </div>
    @else
        <div class="card">
            <p>Nenhum resultado encontrado.</p>
            @if(isset($datasDisponiveis) && $datasDisponiveis->isNotEmpty())
                <p>Datas disponíveis:</p>
                <ul>
                    @foreach($datasDisponiveis->take(5) as $data)
                        <li><a href="?data={{ $data['value'] }}" style="color: #3b82f6;">{{ $data['label'] }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif
</body>
</html>

