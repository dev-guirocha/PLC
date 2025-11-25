# Fluxo de Comunicação de Depósito

## Visão Geral

O sistema de depósito funciona através de uma comunicação entre o frontend (SPA), a API Laravel e os gateways de pagamento externos (SuitPay, DigitoPay, Ezzepay, BSPay).

## Fluxo Completo

### 1. **Frontend - Solicitação de Depósito**
- O usuário acessa `/profile/deposit`
- Preenche o formulário com:
  - Valor do depósito
  - Gateway escolhido (suitpay, ezzepay, digitopay, bspay)
  - CPF (para alguns gateways)

### 2. **API - Endpoint de Pagamento**
**Rota:** `POST /api/wallet/deposit/payment`

**Controller:** `App\Http\Controllers\Api\Wallet\DepositController::submitPayment()`

**Autenticação:** Requer middleware `auth.jwt` (usuário logado)

**Fluxo:**
```php
public function submitPayment(Request $request)
{
    switch ($request->gateway) {
        case 'suitpay':
            return self::requestQrcode($request);
        case 'ezzepay':
            return self::requestQrcodeEzze($request);
        case 'digitopay':
            return self::requestQrcodeDigito($request);
        case 'bspay': 
            return self::requestQrcodeBsPay($request); 
    }
}
```

### 3. **Trait do Gateway - Geração do QR Code**

Cada gateway tem um trait específico que implementa o método `requestQrcode()`:

#### Exemplo: SuitPay (`App\Traits\Gateways\SuitpayTrait`)

**Passos:**
1. **Validação:** Verifica se o valor está dentro dos limites (`min_deposit` e `max_deposit`)
2. **Geração de Credenciais:** Busca as credenciais do gateway no banco de dados
   ```php
   self::generateCredentials(); // Busca suitpay_uri, suitpay_cliente_id, suitpay_cliente_secret
   ```
3. **Requisição ao Gateway:** Faz uma requisição HTTP POST para a API do gateway
   ```php
   Http::withHeaders([
       'ci' => self::$clienteId,
       'cs' => self::$clienteSecret
   ])->post(self::$uri . 'gateway/request-qrcode', [
       "requestNumber" => time(),
       "dueDate" => Carbon::now()->addDay(),
       "amount" => \Helper::amountPrepare($request->amount),
       "callbackUrl" => url('/suitpay/callback', [], true) . "?id=" . $idUnico,
       "client" => [
           "name" => auth('api')->user()->name,
           "document" => $randomDocument,
           "email" => auth('api')->user()->email
       ],
   ]);
   ```
4. **Criação de Registros:** Se a requisição for bem-sucedida:
   - Cria um registro em `transactions` (status = 0, pendente)
   - Cria um registro em `deposits` (status = 0, pendente)
5. **Retorno:** Retorna o QR Code PIX para o frontend
   ```php
   return [
       'status' => true,
       'idTransaction' => $responseData['idTransaction'],
       'qrcode' => $responseData['paymentCode']
   ];
   ```

### 4. **Frontend - Exibição do QR Code**
- O frontend recebe o QR Code e exibe para o usuário
- O usuário escaneia e faz o pagamento via PIX

### 5. **Gateway - Webhook/Callback**
Quando o pagamento é confirmado, o gateway externo envia uma notificação (webhook) para:

**Rota:** `POST /suitpay/callback`

**Controller:** `App\Http\Controllers\Gateway\SuitPayController::callbackMethod()`

**Fluxo:**
```php
public function callbackMethod(Request $request)
{
    $data = $request->all();
    
    if(isset($data['idTransaction']) && $data['typeTransaction'] == 'PIX') {
        if($data['statusTransaction'] == "PAID_OUT" || $data['statusTransaction'] == "PAYMENT_ACCEPT") {
            if(self::finalizePayment($data['idTransaction'], $request->input("id"))) {
                return response()->json([], 200);
            }
        }
    }
}
```

### 6. **Finalização do Pagamento**

O método `finalizePayment()` no trait do gateway:

1. **Busca a Transação:** Encontra a transação pendente pelo `idTransaction`
2. **Atualiza a Carteira:** Adiciona o valor ao saldo do usuário
   ```php
   $wallet->increment('balance', $transaction->price);
   ```
3. **Bonus Inicial:** Se for o primeiro depósito, aplica o bônus inicial
   ```php
   if($checkTransactions == 0) {
       $bonus = Helper::porcentagem_xn($setting->initial_bonus, $transaction->price);
       $wallet->increment('balance_bonus', $bonus);
   }
   ```
4. **Rollover:** Configura o rollover do depósito e bônus
5. **Atualiza Status:** Marca a transação e o depósito como concluídos (status = 1)
6. **Notificações:** Envia notificação para os administradores
7. **Afiliados:** Processa comissões de afiliados (CPA, RevShare)

## Estrutura de Dados

### Tabela `transactions`
- `payment_id`: ID da transação no gateway
- `user_id`: ID do usuário
- `payment_method`: Método de pagamento (pix)
- `price`: Valor da transação
- `status`: 0 = pendente, 1 = pago
- `idUnico`: ID único para validação do callback

### Tabela `deposits`
- `payment_id`: ID da transação no gateway
- `user_id`: ID do usuário
- `amount`: Valor do depósito
- `type`: Tipo (pix)
- `status`: 0 = pendente, 1 = concluído

### Tabela `gateways`
- Armazena as credenciais de cada gateway:
  - `suitpay_uri`, `suitpay_cliente_id`, `suitpay_cliente_secret`
  - `ezze_uri`, `ezze_client`, `ezze_secret`, etc.

## Segurança

1. **Autenticação JWT:** Todas as rotas de depósito requerem autenticação
2. **Validação de Valores:** Verifica limites mínimos e máximos
3. **Validação de Callback:** Verifica o `idUnico` para evitar fraudes
4. **Status da Transação:** Só finaliza se o status for "PAID_OUT" ou "PAYMENT_ACCEPT"

## Consulta de Status

O frontend pode consultar o status de uma transação:

**Rota:** `GET /api/wallet/deposit/consult-status`

**Resposta:**
- `PAID`: Pagamento confirmado
- `PENDING`: Aguardando pagamento
- `NOT_FOUND`: Transação não encontrada

## Gateways Suportados

1. **SuitPay** (`suitpay`)
2. **Ezzepay** (`ezzepay`)
3. **DigitoPay** (`digitopay`)
4. **BSPay** (`bspay`)

Cada gateway tem seu próprio trait e implementação, mas seguem o mesmo padrão de comunicação.

