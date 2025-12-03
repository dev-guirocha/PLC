<?php
/**
 * Visualizador de Logs da Playfiver
 * Acesse: https://pandaloterias.com.br/playfiver-logs.php
 */

$logFile = '../storage/logs/laravel.log';

// Pega as últimas linhas do log
$lines = [];
if (file_exists($logFile)) {
    $handle = fopen($logFile, 'r');
    if ($handle) {
        // Lê as últimas 500 linhas
        $buffer = [];
        while (($line = fgets($handle)) !== false) {
            $buffer[] = $line;
            if (count($buffer) > 500) {
                array_shift($buffer);
            }
        }
        fclose($handle);
        $lines = $buffer;
    }
}

// Filtra apenas logs da Playfiver
$playfiverLogs = [];
$currentLog = null;

foreach ($lines as $line) {
    // Detecta início de novo log
    if (preg_match('/\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\].*?(PlayFiver|🎮|✅|❌)/', $line, $matches)) {
        if ($currentLog !== null) {
            $playfiverLogs[] = $currentLog;
        }
        $currentLog = [
            'timestamp' => $matches[1],
            'content' => $line,
            'type' => 'info'
        ];
        
        if (strpos($line, 'ERROR') !== false || strpos($line, '❌') !== false) {
            $currentLog['type'] = 'error';
        } elseif (strpos($line, '✅') !== false || strpos($line, 'SUCCESS') !== false) {
            $currentLog['type'] = 'success';
        } elseif (strpos($line, 'REQUEST') !== false || strpos($line, '🎮') !== false) {
            $currentLog['type'] = 'request';
        }
    } elseif ($currentLog !== null) {
        // Continua o log atual
        $currentLog['content'] .= $line;
    }
}

if ($currentLog !== null) {
    $playfiverLogs[] = $currentLog;
}

// Inverte para mostrar mais recentes primeiro
$playfiverLogs = array_reverse($playfiverLogs);

// Se for requisição AJAX, retorna JSON
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    echo json_encode($playfiverLogs);
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logs Playfiver - Real Time</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Courier New', monospace; 
            background: #0a0e27; 
            color: #fff; 
            padding: 20px;
        }
        .container { max-width: 1400px; margin: 0 auto; }
        h1 { 
            color: #03fc77; 
            margin-bottom: 20px; 
            text-align: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .controls {
            background: #1a1f3a;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        .btn {
            background: #03fc77;
            color: #000;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn:hover { opacity: 0.8; }
        .btn-clear {
            background: #ff3333;
            color: #fff;
        }
        .status {
            padding: 8px 15px;
            background: #0a0e27;
            border-radius: 5px;
            border: 1px solid #03fc77;
        }
        .status.active {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { border-color: #03fc77; }
            50% { border-color: #03fc7750; }
        }
        .log-item {
            background: #1a1f3a;
            border-left: 4px solid #666;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-size: 13px;
            line-height: 1.6;
        }
        .log-item.error {
            border-left-color: #ff3333;
            background: #2a1f1f;
        }
        .log-item.success {
            border-left-color: #03fc77;
            background: #1f2a1f;
        }
        .log-item.request {
            border-left-color: #ffa500;
            background: #2a251f;
        }
        .log-timestamp {
            color: #999;
            font-size: 12px;
            margin-bottom: 8px;
            font-family: 'Segoe UI', sans-serif;
        }
        .log-content {
            color: #e0e0e0;
            white-space: pre-wrap;
            word-break: break-all;
        }
        .no-logs {
            text-align: center;
            padding: 60px;
            color: #666;
            font-size: 18px;
        }
        .legend {
            display: flex;
            gap: 20px;
            font-size: 12px;
            font-family: 'Segoe UI', sans-serif;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .legend-color {
            width: 20px;
            height: 3px;
            border-radius: 2px;
        }
        .filter {
            display: flex;
            gap: 10px;
        }
        .filter label {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            padding: 5px 10px;
            background: #0a0e27;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎮 Logs Playfiver - Tempo Real</h1>

        <div class="controls">
            <button class="btn" onclick="refresh()">🔄 Atualizar</button>
            <button class="btn" onclick="toggleAutoRefresh()">
                <span id="autoRefreshText">▶️ Auto Refresh (OFF)</span>
            </button>
            <button class="btn btn-clear" onclick="clearDisplay()">🗑️ Limpar Tela</button>
            
            <div class="status" id="status">
                Aguardando...
            </div>

            <div class="legend">
                <div class="legend-item">
                    <div class="legend-color" style="background: #ffa500;"></div>
                    <span>Request</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background: #03fc77;"></div>
                    <span>Success</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background: #ff3333;"></div>
                    <span>Error</span>
                </div>
            </div>
        </div>

        <div id="logs">
            <?php if (empty($playfiverLogs)): ?>
                <div class="no-logs">
                    📭 Nenhum log da Playfiver encontrado<br>
                    <small style="color: #999; margin-top: 10px; display: block;">
                        Tente lançar um jogo para gerar logs
                    </small>
                </div>
            <?php else: ?>
                <?php foreach ($playfiverLogs as $log): ?>
                    <div class="log-item <?php echo $log['type']; ?>">
                        <div class="log-timestamp">⏰ <?php echo $log['timestamp']; ?></div>
                        <div class="log-content"><?php echo htmlspecialchars($log['content']); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        let autoRefresh = false;
        let refreshInterval = null;

        function refresh() {
            const statusEl = document.getElementById('status');
            statusEl.textContent = 'Carregando...';
            statusEl.classList.add('active');

            fetch('?ajax=1')
                .then(r => r.json())
                .then(logs => {
                    const logsContainer = document.getElementById('logs');
                    
                    if (logs.length === 0) {
                        logsContainer.innerHTML = `
                            <div class="no-logs">
                                📭 Nenhum log da Playfiver encontrado<br>
                                <small style="color: #999; margin-top: 10px; display: block;">
                                    Tente lançar um jogo para gerar logs
                                </small>
                            </div>
                        `;
                    } else {
                        logsContainer.innerHTML = logs.map(log => `
                            <div class="log-item ${log.type}">
                                <div class="log-timestamp">⏰ ${log.timestamp}</div>
                                <div class="log-content">${escapeHtml(log.content)}</div>
                            </div>
                        `).join('');
                    }

                    statusEl.textContent = `✅ ${logs.length} logs encontrados`;
                    statusEl.classList.remove('active');
                })
                .catch(err => {
                    statusEl.textContent = '❌ Erro ao carregar';
                    statusEl.classList.remove('active');
                    console.error(err);
                });
        }

        function toggleAutoRefresh() {
            autoRefresh = !autoRefresh;
            const btn = document.getElementById('autoRefreshText');
            
            if (autoRefresh) {
                btn.textContent = '⏸️ Auto Refresh (ON)';
                refreshInterval = setInterval(refresh, 3000);
                refresh();
            } else {
                btn.textContent = '▶️ Auto Refresh (OFF)';
                clearInterval(refreshInterval);
            }
        }

        function clearDisplay() {
            document.getElementById('logs').innerHTML = `
                <div class="no-logs">
                    🧹 Tela limpa<br>
                    <small style="color: #999; margin-top: 10px; display: block;">
                        Clique em "Atualizar" para recarregar os logs
                    </small>
                </div>
            `;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Auto-refresh inicial
        // toggleAutoRefresh();
    </script>
</body>
</html>

