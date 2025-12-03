<?php
// Verifica saldo do agente na Playfiver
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
    <title>Saldo do Agente Playfiver</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #0a0e27; 
            color: #fff; 
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container { 
            max-width: 600px; 
            width: 100%;
        }
        h1 { 
            color: #03fc77; 
            margin-bottom: 30px; 
            font-size: 32px;
            text-align: center;
        }
        .card { 
            background: #1a1f3a; 
            border: 2px solid #03fc77; 
            border-radius: 10px; 
            padding: 30px; 
            margin-bottom: 20px;
            text-align: center;
        }
        .balance {
            font-size: 48px;
            font-weight: bold;
            color: #03fc77;
            margin: 20px 0;
        }
        .balance.zero {
            color: #ff3333;
        }
        .status { 
            padding: 15px; 
            border-radius: 5px; 
            margin: 15px 0;
        }
        .success { background: #1a4d2e; border-left: 4px solid #03fc77; }
        .error { background: #4d1a1a; border-left: 4px solid #ff3333; }
        .warning { background: #4d3a1a; border-left: 4px solid #ffaa00; }
        .info { background: #1a2a4d; border-left: 4px solid #3399ff; }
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
            font-size: 16px;
        }
        .btn:hover { opacity: 0.8; }
        .label { color: #999; font-size: 14px; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>💰 Saldo do Agente Playfiver</h1>

        <?php
        try {
            $key = \App\Models\GamesKey::first();
            
            if (!$key) {
                echo '<div class="card">';
                echo '<div class="status error">❌ Configuração não encontrada</div>';
                echo '<p>Configure as credenciais em <a href="/admin/chaves-dos-jogos" style="color: #03fc77;">/admin/chaves-dos-jogos</a></p>';
                echo '</div>';
                exit;
            }
            
            $token = $key->getAttributes()['playfiver_token'] ?? null;
            $secret = $key->getAttributes()['playfiver_secret'] ?? null;
            
            if (empty($token) || empty($secret)) {
                echo '<div class="card">';
                echo '<div class="status error">❌ Credenciais não configuradas</div>';
                echo '<p>Configure em <a href="/admin/chaves-dos-jogos" style="color: #03fc77;">/admin/chaves-dos-jogos</a></p>';
                echo '</div>';
                exit;
            }

            // Busca saldo do agente
            $response = \Illuminate\Support\Facades\Http::withOptions([
                'curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4],
            ])->timeout(15)->post("https://api.playfivers.com/api/v2/balance", [
                "agentToken" => $token,
                "secretKey" => $secret,
            ]);

            echo '<div class="card">';
            
            if ($response->successful()) {
                $data = $response->json();
                $balance = $data['data']['balance'] ?? 0;
                
                echo '<div class="label">Saldo Disponível do Agente:</div>';
                echo '<div class="balance' . ($balance <= 0 ? ' zero' : '') . '">';
                echo 'R$ ' . number_format($balance, 2, ',', '.');
                echo '</div>';
                
                // Atualiza no banco
                $key->update(['saldo_agente' => $balance]);
                
                if ($balance <= 0) {
                    echo '<div class="status error">';
                    echo '❌ <strong>SALDO INSUFICIENTE!</strong><br><br>';
                    echo 'Este é o problema! Seu agente não tem créditos na Playfiver.<br>';
                    echo 'Os jogos não vão abrir até você adicionar saldo ao agente.';
                    echo '</div>';
                    
                    echo '<div class="status warning">';
                    echo '💡 <strong>Como Resolver:</strong><br><br>';
                    echo '1. Acesse o painel da Playfiver<br>';
                    echo '2. Faça login como agente<br>';
                    echo '3. Adicione créditos à conta do agente<br>';
                    echo '4. Entre em contato com o suporte se necessário';
                    echo '</div>';
                    
                    echo '<a href="https://playfiver.com" target="_blank" class="btn">🌐 Painel Playfiver</a>';
                    echo '<a href="https://t.me/playfiver" target="_blank" class="btn">💬 Suporte Telegram</a>';
                    
                } else {
                    echo '<div class="status success">';
                    echo '✅ Saldo OK! Você pode abrir jogos normalmente.';
                    echo '</div>';
                    
                    echo '<div class="status info">';
                    echo '📊 <strong>Informações:</strong><br><br>';
                    echo '• Webhook configurado: <code>/api/playfiver/webhook</code><br>';
                    echo '• URL completa: <code>https://pandaloterias.com.br/api/playfiver/webhook</code><br>';
                    echo '• Configure esta URL no painel da Playfiver';
                    echo '</div>';
                }
                
            } else {
                $errorBody = $response->body();
                
                echo '<div class="status error">';
                echo '❌ Erro ao consultar API da Playfiver<br><br>';
                echo '<strong>Status:</strong> ' . $response->status() . '<br>';
                echo '<strong>Erro:</strong> ' . htmlspecialchars($errorBody);
                echo '</div>';
                
                echo '<div class="status warning">';
                echo '⚠️ <strong>Possíveis causas:</strong><br><br>';
                echo '• Credenciais inválidas<br>';
                echo '• Agente desativado<br>';
                echo '• IP bloqueado';
                echo '</div>';
                
                echo '<a href="/admin/chaves-dos-jogos" class="btn">⚙️ Configurar Credenciais</a>';
                echo '<a href="https://playfiver.com" target="_blank" class="btn">🌐 Painel Playfiver</a>';
            }
            
            echo '</div>';
            
            // Botão de reload
            echo '<div style="text-align: center; margin-top: 20px;">';
            echo '<button onclick="location.reload()" class="btn">🔄 Atualizar Saldo</button>';
            echo '</div>';

        } catch (\Exception $e) {
            echo '<div class="card">';
            echo '<div class="status error">❌ Erro: ' . htmlspecialchars($e->getMessage()) . '</div>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>

