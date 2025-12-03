# 📡 Configuração do Webhook Playfiver

## URL do Webhook

Configure esta URL no painel da Playfiver:

```
https://pandaloterias.com.br/api/playfiver/webhook
```

**✅ ROTA CORRIGIDA:** Agora funciona com POST no prefixo `/api`

---

## ⚙️ Como Configurar

1. **Acesse o painel da Playfiver:**
   - https://playfiver.com

2. **Faça login como agente**

3. **Vá em Configurações do Agente**

4. **Configure o Webhook URL:**
   ```
   https://pandaloterias.com.br/api/playfiver/webhook
   ```

5. **Salve as configurações**

---

## 🔄 O Que o Webhook Faz

O webhook processa 3 tipos de callbacks da Playfiver:

### 1. **Balance** (Consulta de Saldo)
- A Playfiver consulta o saldo do usuário
- Retorna: `balance`, `balance_bonus`, `balance_withdrawal`
- URL interna: `getBalancePlayFiverAPI()`

### 2. **WinBet** (Aposta/Ganho)
- Processa apostas e ganhos do usuário
- Débita o valor da aposta
- Credita ganhos se houver
- Salva na tabela `orders`
- Gera histórico de jogo
- URL interna: `percaOuGanhoPlayFiver()`

### 3. **Refund** (Reembolso)
- Processa devoluções de apostas
- Credita o valor de volta ao usuário
- Marca o pedido como reembolsado
- URL interna: `refundPlayFiverApi()`

---

## 📊 Fluxo de Funcionamento

```
┌─────────────────────────────────────────────────────────────┐
│  1. Usuário clica para abrir o jogo                        │
│     • Sistema verifica se usuário tem saldo > 0            │
│     • Chama API: game_launch                               │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│  2. Playfiver abre o jogo                                   │
│     • Retorna launch_url                                    │
│     • Usuário é redirecionado para o jogo                  │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│  3. Durante o jogo - Webhook é chamado                      │
│     • Balance: Consulta saldo                              │
│     • WinBet: Processa aposta/ganho                        │
│     • Refund: Processa reembolso (se necessário)          │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│  4. Sistema processa a transação                            │
│     • Atualiza saldo do usuário                            │
│     • Salva na tabela orders                               │
│     • Gera histórico de jogo                               │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔍 Testando o Webhook

### Logs
Os webhooks são logados em: `storage/logs/laravel.log`

Procure por:
- `PlayFiver game_launch request`
- `PlayFiver game_launch success`
- `PlayFiver game_launch error`

### Testando Manualmente
Você pode testar com Postman/Insomnia:

**URL:** `https://pandaloterias.com.br/api/playfiver/webhook`

**Method:** `POST`

**Body (Balance):**
```json
{
    "type": "Balance",
    "user_code": "user@example.com"
}
```

**Body (WinBet):**
```json
{
    "type": "WinBet",
    "user_code": "user@example.com",
    "game_type": "slots",
    "slots": {
        "round_id": "test123",
        "txn_id": "txn123",
        "game_code": "126",
        "bet": 10.00,
        "win": 15.00
    }
}
```

---

## ⚠️ Problema Comum: Saldo Insuficiente

Se você recebe erro **"Saldo insuficiente na carteira"**, o problema é:

### ❌ NÃO é o saldo do usuário
O usuário pode ter R$ 100, R$ 1000 - não importa.

### ✅ É o saldo do AGENTE na Playfiver
O agente precisa ter créditos na conta da Playfiver para os jogos funcionarem.

**Solução:**
1. Acesse: https://playfiver.com
2. Faça login como agente
3. Adicione créditos ao agente
4. Verifique o saldo em: https://pandaloterias.com.br/check-agent-balance.php

---

## 🛠️ Arquivos Importantes

- **Trait:** `app/Traits/Providers/PlayFiverTrait.php`
- **Route:** `routes/groups/provider/playFiver.php`
- **Controller:** `app/Http/Controllers/Api/Games/GameController.php`
- **Model:** `app/Models/GamesKey.php`

---

## 📞 Suporte

- **Painel:** https://playfiver.com
- **Telegram:** https://t.me/playfiver
- **Verificar Saldo:** https://pandaloterias.com.br/check-agent-balance.php
- **Diagnóstico:** https://pandaloterias.com.br/test-playfiver.php

