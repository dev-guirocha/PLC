# 🎮 Fluxo de Lançamento de Jogo

## 📋 Resumo

Quando um usuário clica para jogar, o frontend faz uma requisição para a API que retorna a URL do jogo. O fluxo envolve autenticação, verificação de saldo, e comunicação com a Playfiver.

---

## 🔄 Fluxo Completo

```
┌─────────────┐
│  USUÁRIO    │
│  (Frontend) │
└──────┬──────┘
       │
       │ 1. Clica para jogar
       │
       ▼
┌─────────────────────────────────┐
│  GET /api/games/single/{game_id}│
│  Header: Authorization Bearer   │
└──────┬──────────────────────────┘
       │
       │ 2. Verifica autenticação
       │ 3. Verifica saldo > 0
       │
       ▼
┌──────────────────────────┐
│  GameController::show()  │
│  - Busca jogo no BD      │
│  - Valida saldo          │
│  - Chama Playfiver       │
└──────┬───────────────────┘
       │
       │ 4. Chama playFiverLaunch()
       │
       ▼
┌────────────────────────────────┐
│  PlayFiverTrait::playFiverLaunch()│
│  - Credenciais Playfiver        │
│  - Consulta saldo agente        │
│  - Requisita game_launch        │
└──────┬─────────────────────────┘
       │
       │ 5. POST https://api.playfivers.com/api/v2/game_launch
       │
       ▼
┌───────────────────────┐
│  API PLAYFIVER        │
│  - Valida IP whitelist│
│  - Valida saldo agente│
│  - Gera URL do jogo   │
└──────┬────────────────┘
       │
       │ 6. Retorna launch_url
       │
       ▼
┌──────────────────────┐
│  RESPOSTA JSON       │
│  {                   │
│    game: {...},      │
│    gameUrl: "...",   │
│    token: "..."      │
│  }                   │
└──────┬───────────────┘
       │
       │ 7. Frontend abre URL
       │
       ▼
┌──────────────────┐
│  USUÁRIO JOGA    │
└──────────────────┘
```

---

## 📡 Requisição do Frontend

### **Endpoint**
```
GET /api/games/single/{game_id}
```

### **Headers**
```
Authorization: Bearer {jwt_token}
Content-Type: application/json
```

### **Exemplo com JavaScript**
```javascript
// Exemplo 1: Com fetch
const gameId = 1; // ID do jogo

fetch(`https://pandaloterias.com.br/api/games/single/${gameId}`, {
    method: 'GET',
    headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json'
    }
})
.then(response => response.json())
.then(data => {
    if (data.gameUrl) {
        // Abre o jogo em iframe ou nova janela
        window.open(data.gameUrl, '_blank');
    } else {
        console.error('Erro:', data.error);
    }
})
.catch(error => console.error('Erro:', error));
```

```javascript
// Exemplo 2: Com axios
import axios from 'axios';

const launchGame = async (gameId) => {
    try {
        const response = await axios.get(
            `https://pandaloterias.com.br/api/games/single/${gameId}`,
            {
                headers: {
                    'Authorization': `Bearer ${localStorage.getItem('token')}`
                }
            }
        );
        
        if (response.data.gameUrl) {
            window.open(response.data.gameUrl, '_blank');
        }
    } catch (error) {
        if (error.response) {
            alert(error.response.data.error);
        }
    }
};

// Uso:
launchGame(1);
```

### **Exemplo com cURL (para testes)**
```bash
curl -X GET "https://pandaloterias.com.br/api/games/single/1" \
  -H "Authorization: Bearer SEU_TOKEN_JWT" \
  -H "Content-Type: application/json"
```

---

## ✅ Resposta de Sucesso

**Status:** `200 OK`

```json
{
    "game": {
        "id": 1,
        "game_name": "Fortune Tiger",
        "game_code": "126",
        "game_id": "126",
        "provider": {
            "id": 1,
            "name": "PG Soft"
        },
        "distribution": "play_fiver"
    },
    "gameUrl": "https://api.playfiver.net/game/launch?token=xyz123...",
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

### **O que fazer com a resposta:**
1. Pegue o `gameUrl`
2. Abra em um **iframe** ou **nova janela**
3. O usuário joga diretamente nessa URL

---

## ❌ Possíveis Erros

### **1. Usuário não autenticado**
**Status:** `400 Bad Request`
```json
{
    "error": "Você precisa tá autenticado para jogar",
    "status": false
}
```

### **2. Saldo insuficiente (usuário)**
**Status:** `200 OK`
```json
{
    "error": "Você precisa ter saldo para jogar",
    "status": false,
    "action": "deposit"
}
```

### **3. IP não autorizado (Playfiver)**
**Status:** `400 Bad Request`
```json
{
    "error": {
        "msg": "🚫 IP da VPS não está no whitelist da Playfiver",
        "solution": "Configure o IP em: https://pandaloterias.com.br/check-vps-ip.php",
        "status_code": 403
    },
    "status": false
}
```

### **4. Saldo do agente insuficiente**
**Status:** `400 Bad Request`
```json
{
    "error": {
        "msg": "⚠️ Saldo do agente Playfiver insuficiente",
        "solution": "Verifique em: https://pandaloterias.com.br/check-agent-balance.php",
        "status_code": 402
    },
    "status": false
}
```

### **5. Jogo não encontrado**
**Status:** `500 Internal Server Error`
```json
{
    "error": "",
    "status": false
}
```

---

## 🔐 Validações Realizadas

| Validação | Onde | O que verifica |
|-----------|------|----------------|
| **Autenticação JWT** | Middleware `auth.jwt` | Token válido |
| **Saldo do usuário** | `GameController::show()` | `wallet->total_balance > 0` |
| **Jogo ativo** | `GameController::show()` | `game->status == 1` |
| **Credenciais Playfiver** | `playFiverLaunch()` | `token`, `secret`, `code` configurados |
| **IP Whitelist** | API Playfiver | IP da VPS autorizado |
| **Saldo do agente** | API Playfiver | Agente tem créditos |

---

## 🛠️ Testando Manualmente

### **1. Via Postman/Insomnia**

1. **Faça login** para obter o token:
   ```
   POST /api/auth/login
   Body: { "email": "user@example.com", "password": "123456" }
   ```

2. **Lance o jogo:**
   ```
   GET /api/games/single/1
   Header: Authorization: Bearer {token_obtido_no_login}
   ```

3. **Abra a `gameUrl`** retornada no navegador

### **2. Via Página de Teste (criar)**

Crie: `public/test-game-launch.html`

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Teste Lançamento de Jogo</title>
</head>
<body style="background: #0a0e27; color: #fff; font-family: sans-serif; padding: 40px;">
    <h1>🎮 Teste de Lançamento de Jogo</h1>
    
    <div style="background: #1a1f3a; padding: 30px; border-radius: 10px; max-width: 600px;">
        <label>Token JWT:</label>
        <input type="text" id="token" placeholder="Cole o token aqui" 
               style="width: 100%; padding: 10px; margin: 10px 0; background: #0a0e27; color: #03fc77; border: 1px solid #03fc77; border-radius: 5px;">
        
        <label>ID do Jogo:</label>
        <input type="number" id="gameId" value="1" 
               style="width: 100%; padding: 10px; margin: 10px 0; background: #0a0e27; color: #fff; border: 1px solid #03fc77; border-radius: 5px;">
        
        <button onclick="launchGame()" 
                style="width: 100%; padding: 15px; background: #03fc77; color: #000; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; margin-top: 20px;">
            🚀 Lançar Jogo
        </button>
        
        <pre id="response" style="background: #0a0e27; padding: 15px; border-radius: 5px; margin-top: 20px; border: 1px solid #03fc77; max-height: 400px; overflow-y: auto;"></pre>
    </div>

    <script>
        async function launchGame() {
            const token = document.getElementById('token').value;
            const gameId = document.getElementById('gameId').value;
            const responseEl = document.getElementById('response');
            
            if (!token) {
                alert('Informe o token JWT');
                return;
            }
            
            try {
                responseEl.textContent = 'Carregando...';
                
                const response = await fetch(`https://pandaloterias.com.br/api/games/single/${gameId}`, {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json'
                    }
                });
                
                const data = await response.json();
                responseEl.textContent = JSON.stringify(data, null, 2);
                
                if (data.gameUrl) {
                    if (confirm('Jogo disponível! Abrir em nova janela?')) {
                        window.open(data.gameUrl, '_blank', 'width=1200,height=800');
                    }
                }
            } catch (error) {
                responseEl.textContent = `Erro: ${error.message}`;
            }
        }
    </script>
</body>
</html>
```

**Acesse:** `https://pandaloterias.com.br/test-game-launch.html`

---

## 🔍 Troubleshooting

| Problema | Causa | Solução |
|----------|-------|---------|
| `401 Unauthorized` | Token inválido/expirado | Faça login novamente |
| `Saldo insuficiente` | User sem créditos | Fazer depósito em `/profile/deposit` |
| `IP whitelist` | VPS não autorizada | Configurar em [check-vps-ip.php](https://pandaloterias.com.br/check-vps-ip.php) |
| `Saldo agente` | Playfiver sem créditos | Adicionar em painel Playfiver |
| `Jogo não carrega` | Webhook não configurado | Configurar webhook: `/api/playfiver/webhook` |

---

## 📝 Checklist de Funcionamento

- [ ] Usuário autenticado (tem JWT token)
- [ ] Usuário tem saldo > 0
- [ ] Jogo existe e está ativo (status = 1)
- [ ] Credenciais Playfiver configuradas em `/admin/chaves-dos-jogos`
- [ ] IP da VPS no whitelist da Playfiver
- [ ] Agente Playfiver tem créditos
- [ ] Webhook configurado: `https://pandaloterias.com.br/api/playfiver/webhook`

---

## 🎯 Resumo Rápido

**Endpoint:** `GET /api/games/single/{game_id}`

**Header:** `Authorization: Bearer {token}`

**Sucesso:** Retorna `{ gameUrl: "..." }` - Abra essa URL

**Erros comuns:**
- Sem saldo → depositar
- IP bloqueado → whitelist
- Sem créditos agente → adicionar na Playfiver

