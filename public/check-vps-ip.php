<?php
/**
 * Script para descobrir o IP público da VPS
 * Acesse: https://pandaloterias.com.br/check-vps-ip.php
 */

header('Content-Type: application/json; charset=utf-8');

$info = [];

// 1. IP público da VPS (visto pela internet)
$info['ip_publico_vps'] = [
    'metodo_1' => @file_get_contents('https://api.ipify.org'),
    'metodo_2' => @file_get_contents('https://icanhazip.com'),
    'metodo_3' => @file_get_contents('https://ipinfo.io/ip'),
];

// 2. IPs locais do servidor
$info['ips_servidor'] = [];
if (function_exists('gethostname')) {
    $hostname = gethostname();
    $info['hostname'] = $hostname;
    $info['ips_servidor'] = gethostbyname($hostname);
}

// 3. Informações do servidor
$info['servidor'] = [
    'SERVER_ADDR' => $_SERVER['SERVER_ADDR'] ?? 'N/A',
    'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? 'N/A',
    'HTTP_X_FORWARDED_FOR' => $_SERVER['HTTP_X_FORWARDED_FOR'] ?? 'N/A',
    'HTTP_CLIENT_IP' => $_SERVER['HTTP_CLIENT_IP'] ?? 'N/A',
];

// 4. Teste de conectividade com Playfiver
$playfiver_test = [
    'status' => 'testando...',
    'pode_conectar' => false,
];

try {
    $ch = curl_init('https://api.playfiver.net');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    $playfiver_test = [
        'status' => 'testado',
        'pode_conectar' => !empty($response) || $httpCode > 0,
        'http_code' => $httpCode,
        'tem_resposta' => !empty($response),
        'erro_curl' => $error ?: 'Nenhum',
    ];
} catch (Exception $e) {
    $playfiver_test = [
        'status' => 'erro',
        'pode_conectar' => false,
        'erro' => $e->getMessage(),
    ];
}

$info['teste_playfiver'] = $playfiver_test;

// 5. Verificação de firewall/SELinux
$info['firewall'] = [
    'nota' => 'Execute no servidor: sudo iptables -L -n -v | grep 443',
];

// 6. IP mais provável para whitelist
$ip_provavel = $info['ip_publico_vps']['metodo_1'] 
    ?? $info['ip_publico_vps']['metodo_2'] 
    ?? $info['ip_publico_vps']['metodo_3'] 
    ?? $info['servidor']['SERVER_ADDR'];

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IP da VPS - Playfiver Whitelist</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #0a0e27; 
            color: #fff; 
            padding: 20px;
        }
        .container { max-width: 900px; margin: 50px auto; }
        h1 { 
            color: #03fc77; 
            margin-bottom: 30px; 
            text-align: center;
        }
        .card { 
            background: #1a1f3a; 
            border: 2px solid #03fc77; 
            border-radius: 10px; 
            padding: 30px; 
            margin-bottom: 20px;
        }
        .ip-destaque {
            background: #03fc77;
            color: #000;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
            cursor: pointer;
            position: relative;
        }
        .ip-destaque:hover {
            opacity: 0.8;
        }
        .ip-destaque::after {
            content: '📋 Clique para copiar';
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            color: #03fc77;
        }
        .info-section {
            margin: 20px 0;
        }
        .info-section h3 {
            color: #03fc77;
            margin-bottom: 15px;
            border-bottom: 1px solid #03fc77;
            padding-bottom: 10px;
        }
        .info-item {
            background: #0a0e27;
            padding: 12px;
            border-radius: 5px;
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .info-label {
            color: #999;
            font-weight: bold;
        }
        .info-value {
            color: #03fc77;
            font-family: monospace;
        }
        .status-ok {
            color: #03fc77;
        }
        .status-erro {
            color: #ff3333;
        }
        .alert {
            background: #ff3333;
            color: #fff;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .success {
            background: #03fc77;
            color: #000;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        pre {
            background: #0a0e27;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            border: 1px solid #03fc77;
        }
        .copy-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #03fc77;
            color: #000;
            padding: 15px 25px;
            border-radius: 5px;
            font-weight: bold;
            display: none;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div class="copy-notification" id="copyNotification">✅ IP copiado!</div>
    
    <div class="container">
        <h1>🌐 IP da VPS para Whitelist Playfiver</h1>

        <div class="card">
            <h2 style="color: #03fc77; margin-bottom: 20px;">📍 IP Público da VPS</h2>
            <p style="margin-bottom: 10px;">Use este IP no painel da Playfiver:</p>
            
            <div class="ip-destaque" onclick="copyToClipboard('<?php echo $ip_provavel; ?>')">
                <?php echo $ip_provavel; ?>
            </div>

            <?php if ($info['teste_playfiver']['pode_conectar']): ?>
                <div class="success">
                    ✅ VPS consegue se conectar à API da Playfiver
                </div>
            <?php else: ?>
                <div class="alert">
                    ⚠️ VPS NÃO consegue se conectar à API da Playfiver<br>
                    Possível bloqueio de firewall ou IP não liberado
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="info-section">
                <h3>🔍 Verificação de IPs</h3>
                
                <?php foreach ($info['ip_publico_vps'] as $metodo => $ip): ?>
                    <div class="info-item">
                        <span class="info-label"><?php echo strtoupper($metodo); ?>:</span>
                        <span class="info-value"><?php echo $ip ?: 'N/A'; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="info-section">
                <h3>🖥️ Informações do Servidor</h3>
                
                <?php foreach ($info['servidor'] as $key => $value): ?>
                    <div class="info-item">
                        <span class="info-label"><?php echo $key; ?>:</span>
                        <span class="info-value"><?php echo $value; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="info-section">
                <h3>🔌 Teste de Conectividade Playfiver</h3>
                
                <?php foreach ($info['teste_playfiver'] as $key => $value): ?>
                    <div class="info-item">
                        <span class="info-label"><?php echo ucfirst(str_replace('_', ' ', $key)); ?>:</span>
                        <span class="info-value <?php echo $value === true ? 'status-ok' : ($value === false ? 'status-erro' : ''); ?>">
                            <?php 
                            if (is_bool($value)) {
                                echo $value ? '✅ SIM' : '❌ NÃO';
                            } else {
                                echo $value;
                            }
                            ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card">
            <h3 style="color: #03fc77; margin-bottom: 15px;">📋 Passo a Passo</h3>
            
            <ol style="line-height: 2;">
                <li><strong>Copie o IP acima</strong> (clique no IP verde)</li>
                <li><strong>Acesse o painel da Playfiver</strong></li>
                <li><strong>Vá em Configurações → IP Whitelist</strong></li>
                <li><strong>Cole o IP:</strong> <code style="background: #0a0e27; padding: 5px 10px; border-radius: 3px;"><?php echo $ip_provavel; ?></code></li>
                <li><strong>Salve as configurações</strong></li>
                <li><strong>Aguarde 5-10 minutos</strong> para a mudança propagar</li>
                <li><strong>Teste novamente</strong> lançando um jogo</li>
            </ol>
        </div>

        <div class="card">
            <h3 style="color: #03fc77; margin-bottom: 15px;">🔥 Comandos úteis no servidor</h3>
            
            <p style="margin-bottom: 10px; color: #999;">Se ainda não funcionar, execute no servidor SSH:</p>
            
            <pre># Verificar firewall
sudo iptables -L -n -v | grep 443

# Permitir saída HTTPS (se bloqueado)
sudo iptables -A OUTPUT -p tcp --dport 443 -j ACCEPT

# Verificar IP público pelo terminal
curl https://api.ipify.org

# Testar conexão com Playfiver
curl -v https://api.playfiver.net</pre>
        </div>

        <div class="card" style="background: #0a0e27; border-color: #666;">
            <h3 style="color: #999; margin-bottom: 15px;">🔧 Debug JSON</h3>
            <pre style="font-size: 12px; max-height: 300px; overflow-y: auto;"><?php echo json_encode($info, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?></pre>
        </div>
    </div>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                const notification = document.getElementById('copyNotification');
                notification.style.display = 'block';
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000);
            });
        }
    </script>
</body>
</html>


