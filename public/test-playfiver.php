<?php
// Teste de diagnóstico da Playfiver - Acesse via browser
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico Playfiver</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #0a0e27; 
            color: #fff; 
            padding: 20px; 
        }
        .container { max-width: 900px; margin: 0 auto; }
        h1 { 
            color: #03fc77; 
            margin-bottom: 30px; 
            font-size: 32px;
            text-align: center;
        }
        .section { 
            background: #1a1f3a; 
            border: 2px solid #03fc77; 
            border-radius: 10px; 
            padding: 20px; 
            margin-bottom: 20px; 
        }
        .section h2 { 
            color: #03fc77; 
            margin-bottom: 15px; 
            font-size: 20px;
        }
        .status { 
            padding: 10px; 
            border-radius: 5px; 
            margin: 10px 0; 
            font-family: monospace;
        }
        .success { background: #1a4d2e; border-left: 4px solid #03fc77; }
        .error { background: #4d1a1a; border-left: 4px solid #ff3333; }
        .warning { background: #4d3a1a; border-left: 4px solid #ffaa00; }
        .info { background: #1a2a4d; border-left: 4px solid #3399ff; }
        .credential { 
            font-family: monospace; 
            background: #0a0e27; 
            padding: 8px; 
            border-radius: 5px; 
            margin: 5px 0;
        }
        .btn {
            background: #03fc77;
            color: #000;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
        }
        .btn:hover { opacity: 0.8; }
        code { background: #0a0e27; padding: 2px 6px; border-radius: 3px; }
        pre { 
            background: #0a0e27; 
            padding: 15px; 
            border-radius: 5px; 
            overflow-x: auto;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Diagnóstico Playfiver</h1>

        <?php
        try {
            // Verifica conexão com banco
            echo '<div class="section">';
            echo '<h2>1. Conexão com Banco de Dados</h2>';
            
            try {
                $key = \App\Models\GamesKey::first();
                echo '<div class="status success">✅ Banco de dados OK!</div>';
                
                if (!$key) {
                    echo '<div class="status error">❌ Nenhuma configuração encontrada na tabela games_keys</div>';
                    echo '<div class="status info">👉 Solução: Acesse <a href="/admin/chaves-dos-jogos" style="color: #03fc77;">/admin/chaves-dos-jogos</a> e configure</div>';
                    exit;
                }
            } catch (\Exception $e) {
                echo '<div class="status error">❌ Erro ao conectar: ' . htmlspecialchars($e->getMessage()) . '</div>';
                exit;
            }
            
            echo '</div>';

            // Verifica credenciais
            echo '<div class="section">';
            echo '<h2>2. Credenciais da Playfiver</h2>';
            
            $token = $key->getAttributes()['playfiver_token'] ?? null;
            $secret = $key->getAttributes()['playfiver_secret'] ?? null;
            $code = $key->getAttributes()['playfiver_code'] ?? null;
            
            $hasToken = !empty($token);
            $hasSecret = !empty($secret);
            $hasCode = !empty($code);
            
            echo '<div class="credential">';
            echo '<strong>Token:</strong> ' . ($hasToken ? '✅ Configurado (' . substr($token, 0, 20) . '...)' : '❌ VAZIO') . '<br>';
            echo '<strong>Secret:</strong> ' . ($hasSecret ? '✅ Configurado (' . substr($secret, 0, 20) . '...)' : '❌ VAZIO') . '<br>';
            echo '<strong>Code:</strong> ' . ($hasCode ? '✅ Configurado (' . $code . ')' : '❌ VAZIO');
            echo '</div>';
            
            if (!$hasToken || !$hasSecret || !$hasCode) {
                echo '<div class="status error">❌ Credenciais incompletas!</div>';
                echo '<div class="status info">';
                echo '👉 <strong>Solução:</strong><br>';
                echo '1. Acesse: <a href="/admin/chaves-dos-jogos" style="color: #03fc77;">/admin/chaves-dos-jogos</a><br>';
                echo '2. Preencha os 3 campos<br>';
                echo '3. Para obter credenciais: <a href="https://playfiver.com" target="_blank" style="color: #03fc77;">https://playfiver.com</a>';
                echo '</div>';
                echo '</div></div></body></html>';
                exit;
            }
            
            echo '<div class="status success">✅ Todas as credenciais configuradas!</div>';
            echo '</div>';

            // Testa conexão com API
            echo '<div class="section">';
            echo '<h2>3. Teste de Conexão com API</h2>';
            
            echo '<div class="status info">🔄 Testando API da Playfiver...</div>';
            
            $response = \Illuminate\Support\Facades\Http::withOptions([
                'curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4],
            ])->timeout(15)->post("https://api.playfivers.com/api/v2/balance", [
                "agentToken" => $token,
                "secretKey" => $secret,
            ]);

            echo '<div class="credential">';
            echo '<strong>Status HTTP:</strong> ' . $response->status() . '<br>';
            echo '<strong>URL:</strong> https://api.playfivers.com/api/v2/balance<br>';
            echo '</div>';

            if ($response->successful()) {
                $data = $response->json();
                echo '<div class="status success">✅ Conexão com API OK!</div>';
                
                $balance = $data['data']['balance'] ?? 'N/A';
                echo '<div class="credential">';
                echo '<strong>Saldo do Agente:</strong> ' . $balance;
                echo '</div>';
                
                // Atualiza saldo
                $key->update(['saldo_agente' => $data['data']['balance'] ?? 0]);
                
            } else {
                echo '<div class="status error">❌ Erro na API!</div>';
                
                $errorBody = $response->body();
                $errorData = $response->json();
                
                echo '<pre>' . htmlspecialchars($errorBody) . '</pre>';
                
                echo '<div class="status warning">';
                echo '⚠️ <strong>Possíveis causas:</strong><br>';
                echo '• Credenciais inválidas ou expiradas<br>';
                echo '• Agente desativado no painel<br>';
                echo '• IP do servidor bloqueado<br>';
                echo '</div>';
                
                echo '<div class="status info">';
                echo '👉 <strong>Verifique:</strong><br>';
                echo '1. <a href="https://playfiver.com" target="_blank" style="color: #03fc77;">Painel Playfiver</a> - Se o agente está ativo<br>';
                echo '2. Se as credenciais estão corretas<br>';
                echo '3. Se o IP do servidor está na whitelist';
                echo '</div>';
            }
            
            echo '</div>';

            // Teste de lançamento
            if ($response->successful()) {
                echo '<div class="section">';
                echo '<h2>4. Teste de Lançamento de Jogo</h2>';
                
                $testUser = \App\Models\User::first();
                if ($testUser) {
                    echo '<div class="status info">👤 Usando usuário de teste: ' . $testUser->email . '</div>';
                    
                    $wallet = $testUser->wallet;
                    $balance = (float)$wallet->balance + (float)$wallet->balance_bonus + (float)$wallet->balance_withdrawal;
                    
                    echo '<div class="credential">';
                    echo '<strong>Saldo do usuário:</strong> R$ ' . number_format($balance, 2, ',', '.');
                    echo '</div>';
                    
                    if ($balance <= 0) {
                        echo '<div class="status warning">⚠️ Usuário sem saldo. Adicione saldo para testar o jogo.</div>';
                    }
                    
                    // Busca um jogo da Playfiver
                    $game = \App\Models\Game::where('distribution', 'play_fiver')
                        ->where('status', 1)
                        ->first();
                    
                    if ($game) {
                        echo '<div class="credential">';
                        echo '<strong>Jogo de teste:</strong> ' . $game->game_name . ' (ID: ' . $game->game_id . ')';
                        echo '</div>';
                        
                        echo '<div class="status success">✅ Sistema configurado corretamente!</div>';
                        echo '<div class="status info">';
                        echo '👉 <strong>Próximos passos:</strong><br>';
                        echo '1. Certifique-se de ter saldo<br>';
                        echo '2. Tente abrir o jogo pelo site<br>';
                        echo '3. Se ainda houver erro, verifique os logs em storage/logs/laravel.log';
                        echo '</div>';
                    } else {
                        echo '<div class="status warning">⚠️ Nenhum jogo da Playfiver encontrado</div>';
                        echo '<div class="status info">👉 Sincronize os jogos em <a href="/admin/gerenciamento-de-jogos" style="color: #03fc77;">/admin/gerenciamento-de-jogos</a></div>';
                    }
                } else {
                    echo '<div class="status warning">⚠️ Nenhum usuário encontrado no sistema</div>';
                }
                
                echo '</div>';
            }

            // Links úteis
            echo '<div class="section">';
            echo '<h2>🔗 Links Úteis</h2>';
            echo '<a href="/admin/chaves-dos-jogos" class="btn">⚙️ Configurar Credenciais</a>';
            echo '<a href="/admin/gerenciamento-de-jogos" class="btn">🎮 Sincronizar Jogos</a>';
            echo '<a href="https://playfiver.com" target="_blank" class="btn">🌐 Painel Playfiver</a>';
            echo '<a href="https://t.me/playfiver" target="_blank" class="btn">💬 Suporte Telegram</a>';
            echo '</div>';

        } catch (\Exception $e) {
            echo '<div class="section">';
            echo '<div class="status error">❌ Erro crítico: ' . htmlspecialchars($e->getMessage()) . '</div>';
            echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>

