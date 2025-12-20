<?php

namespace App\Http\Controllers\Api\Bicho;

use App\Http\Controllers\Controller;
use App\Models\BichoAposta;
use App\Models\BichoResultado;
use App\Models\User;
use App\Services\BichoApostaValidatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BichoApostaController extends Controller
{
    private const ORIGENS = [
        'Rio/Federal',
        'Maluquinha',
        'Bahia',
        'Lotece/Lotep',
        'Sao Paulo',
        'Capital',
        'Nacional',
        'Look/Goias',
    ];
    
    // Origens que só podem apostar na quarta e sábado às 20:00
    private const ORIGENS_QUARTA_SABADO = [
        'Rio/Federal',
        'Maluquinha',
    ];

    /**
     * Lista comprovantes (apostas) do usuário autenticado.
     */
    public function index(Request $request): JsonResponse
    {
        $user = auth('api')->user() ?? auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Usuário não autenticado.'], 401);
        }

        $apostas = BichoAposta::where('user_id', $user->id)
            ->latest()
            ->paginate(50);

        return response()->json([
            'data' => $apostas->items(),
            'pagination' => [
                'current_page' => $apostas->currentPage(),
                'last_page' => $apostas->lastPage(),
                'per_page' => $apostas->perPage(),
                'total' => $apostas->total(),
            ],
        ]);
    }

    /**
     * Cria uma aposta de jogo do bicho e gera comprovante.
     */
    public function store(Request $request): JsonResponse
    {
        $user = auth('api')->user() ?? auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Usuário não autenticado.'], 401);
        }

        $wallet = $user->wallet;
        if (!$wallet) {
            return response()->json(['error' => 'Carteira não encontrada para este usuário.'], 400);
        }

        $validated = $request->validate([
            'origem' => ['required', 'string', function ($attr, $value, $fail) {
                if (!in_array($value, self::ORIGENS, true)) {
                    $fail('Origem inválida.');
                }
            }],
            'tipo_sorteio' => ['required', 'string'],
            'tipo_aposta' => ['required', 'string'],
            'premio' => ['required', 'string'],
            'horario' => ['nullable', 'string'],
            'data_sorteio' => ['nullable', 'date'],
            'hora_sorteio' => ['nullable', 'string'],
            'numeros' => ['required', 'array', 'min:1'],
            'numeros.*' => ['string', 'max:50', 'regex:/^\d+$/'],
            'tipo_valor' => ['required', 'in:por_numero,total'],
            'valor' => ['required', 'numeric', 'min:0.01'],
        ]);

        $numeros = array_values(array_filter(array_map('trim', $validated['numeros']), fn ($n) => $n !== ''));
        if (count($numeros) === 0) {
            return response()->json(['error' => 'Informe ao menos um número.'], 422);
        }

        $valor = (float) $validated['valor'];
        $valorTotal = $validated['tipo_valor'] === 'por_numero'
            ? $valor * count($numeros)
            : $valor;
        $valorPorNumero = $validated['tipo_valor'] === 'por_numero'
            ? $valor
            : ($valor / count($numeros));

        // Saldo real: balance + balance_withdrawal (ignora bônus)
        $saldoDisponivel = (float) $wallet->balance + (float) $wallet->balance_withdrawal;
        if ($saldoDisponivel < $valorTotal) {
            $faltante = $valorTotal - $saldoDisponivel;
            return response()->json([
                'error' => 'Saldo insuficiente para realizar a aposta.',
                'saldo_disponivel' => number_format($saldoDisponivel, 2, ',', '.'),
                'valor_necessario' => number_format($faltante, 2, ',', '.'),
                'action' => 'deposit',
                'redirect' => '/profile/deposit'
            ], 402);
        }

        try {
            // Calcula data e hora do sorteio
            $dataSorteio = $validated['data_sorteio'] ?? \Carbon\Carbon::today()->format('Y-m-d');
            $horaSorteio = $this->normalizarHoraSorteio($validated['hora_sorteio'] ?? $validated['horario'] ?? null);

            // Validação especial para origens Rio/Federal e Maluquinha
            if (in_array($validated['origem'], self::ORIGENS_QUARTA_SABADO, true)) {
                $agora = \Carbon\Carbon::now();
                
                // O horário do sorteio sempre será 20:00
                $horaSorteio = '20:00:00';
                
                // Calcula a próxima quarta ou sábado às 20:00
                // Se o usuário informou uma data, usa ela como base, senão usa hoje
                $dataBase = $dataSorteio instanceof \Carbon\Carbon 
                    ? $dataSorteio
                    : ($dataSorteio ? \Carbon\Carbon::parse($dataSorteio) : $agora->copy());
                
                // Se informou horário diferente de 20:00, retorna erro
                if ($validated['hora_sorteio'] || $validated['horario']) {
                    $horaInformada = $this->normalizarHoraSorteio($validated['hora_sorteio'] ?? $validated['horario']);
                    if ($horaInformada && substr($horaInformada, 0, 5) !== '20:00') {
                        return response()->json([
                            'error' => 'Para a origem "' . $validated['origem'] . '", o sorteio ocorre apenas às 20:00.',
                            'origem' => $validated['origem'],
                            'horario_informado' => substr($horaInformada, 0, 5),
                            'horario_esperado' => '20:00',
                        ], 422);
                    }
                }
                
                // Calcula a próxima quarta ou sábado
                $dataSorteioCalculada = $this->calcularProximaQuartaOuSabado($dataBase, $agora);
                
                // Verifica se ainda pode apostar (até 19:59 do dia do sorteio)
                $dataHoraLimite = $dataSorteioCalculada->copy()->setTime(19, 59, 59);
                
                if ($agora->gt($dataHoraLimite) && $agora->format('Y-m-d') === $dataSorteioCalculada->format('Y-m-d')) {
                    return response()->json([
                        'error' => 'Para a origem "' . $validated['origem'] . '", as apostas são permitidas apenas até 19:59 do dia do sorteio.',
                        'origem' => $validated['origem'],
                        'data_sorteio' => $dataSorteioCalculada->format('Y-m-d'),
                        'horario_limite' => '19:59',
                        'horario_atual' => $agora->format('H:i:s'),
                    ], 422);
                }
                
                // Atualiza a data do sorteio para a quarta ou sábado calculada
                $dataSorteio = $dataSorteioCalculada->format('Y-m-d');
            }

            // Valida se o horário do sorteio já passou (impede apostas em sorteios que já aconteceram)
            if ($horaSorteio) {
                $agora = \Carbon\Carbon::now();
                $dataFormatada = $dataSorteio instanceof \Carbon\Carbon 
                    ? $dataSorteio->format('Y-m-d')
                    : $dataSorteio;
                
                $dataHoraSorteio = \Carbon\Carbon::parse($dataFormatada . ' ' . $horaSorteio);
                
                // Se a data do sorteio é hoje e o horário já passou ou está no mesmo minuto, impede a aposta
                if ($dataFormatada === $agora->format('Y-m-d') && $agora->gte($dataHoraSorteio)) {
                    $horaFormatada = substr($horaSorteio, 0, 5); // Remove os segundos para exibição
                    return response()->json([
                        'error' => 'Não é possível apostar em sorteios que já aconteceram. O horário do sorteio (' . $horaFormatada . ') já passou ou está ocorrendo agora.',
                        'horario_sorteio' => $horaFormatada,
                        'horario_atual' => $agora->format('H:i'),
                    ], 422);
                }
            }

            $aposta = DB::transaction(function () use ($user, $wallet, $validated, $numeros, $valorTotal, $valorPorNumero, $dataSorteio, $horaSorteio) {
                $this->debitarSaldo($wallet, $valorTotal);

                return BichoAposta::create([
                    'user_id' => $user->id,
                    'origem' => $validated['origem'],
                    'tipo_sorteio' => $validated['tipo_sorteio'],
                    'tipo_aposta' => $validated['tipo_aposta'],
                    'premio' => $validated['premio'],
                    'horario' => $validated['horario'] ?? null,
                    'data_sorteio' => $dataSorteio,
                    'hora_sorteio' => $horaSorteio,
                    'numeros' => $numeros,
                    'tipo_valor' => $validated['tipo_valor'],
                    'valor' => $validated['valor'],
                    'valor_por_numero' => $valorPorNumero,
                    'valor_total' => $valorTotal,
                    'status' => 'pago',
                    'resultado_status' => 'pendente',
                    'valor_ganho' => 0,
                    'comprovante_code' => $this->gerarComprovante(),
                ]);
            });
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Erro ao registrar a aposta.'], 500);
        }

        // Processa automaticamente se já houver resultado disponível
        $this->processarApostaAutomaticamente($aposta);

        return response()->json([
            'message' => 'Aposta registrada com sucesso.',
            'comprovante' => $aposta,
        ], 201);
    }

    private function gerarComprovante(): string
    {
        return 'BICH-' . Str::upper(Str::random(6));
    }

    /**
     * Processa automaticamente a aposta se já houver resultado disponível
     * Verifica imediatamente ao criar a aposta e processa se o resultado já existir
     */
    private function processarApostaAutomaticamente(BichoAposta $aposta): void
    {
        try {
            if (!$aposta->data_sorteio || !$aposta->hora_sorteio || !$aposta->tipo_sorteio) {
                return;
            }

            $agora = \Carbon\Carbon::now();
            
            // Pega apenas a data (sem hora) para evitar problemas de parse
            $dataFormatada = $aposta->data_sorteio instanceof \Carbon\Carbon 
                ? $aposta->data_sorteio->format('Y-m-d')
                : $aposta->data_sorteio;
            
            $dataHoraSorteio = \Carbon\Carbon::parse($dataFormatada . ' ' . $aposta->hora_sorteio);
            $dataHoraLimite = $dataHoraSorteio->copy()->addMinutes(30); // Até 30 minutos após o sorteio
            
            // Busca resultado correspondente (sempre tenta buscar, independente do horário)
            $horaNormalizada = $this->normalizarHoraSorteio($aposta->hora_sorteio);
            $resultado = BichoResultado::whereDate('data_resultado', $aposta->data_sorteio)
                ->where('hora_resultado', 'like', $horaNormalizada . '%')
                ->where('tipo_sorteio', $aposta->tipo_sorteio)
                ->first();

            // Se encontrou resultado, verifica se já passou o horário do sorteio antes de processar
            if ($resultado) {
                // IMPORTANTE: Só processa se já passou o horário do sorteio
                if ($agora->gte($dataHoraSorteio)) {
                    // Processa a aposta automaticamente
                    $validator = new BichoApostaValidatorService();
                    $validacao = $validator->validarAposta($aposta, $resultado);
                    
                    $aposta->resultado_status = $validacao['ganhou'] ? 'win' : 'lose';
                    $aposta->valor_ganho = $validacao['valor_ganho'];
                    $aposta->save();

                    // Se ganhou, credita automaticamente
                    if ($validacao['ganhou']) {
                        $validator->creditarGanho($aposta, $validacao['valor_ganho']);
                    }
                    
                    \Log::info('Aposta processada automaticamente ao criar (após horário do sorteio)', [
                        'aposta_id' => $aposta->id,
                        'comprovante_code' => $aposta->comprovante_code,
                        'ganhou' => $validacao['ganhou'],
                        'valor_ganho' => $validacao['valor_ganho'],
                        'data_hora_sorteio' => $dataHoraSorteio->format('Y-m-d H:i:s'),
                        'agora' => $agora->format('Y-m-d H:i:s'),
                    ]);
                } else {
                    // Resultado existe mas ainda não passou o horário do sorteio
                    // Mantém pendente até o horário correto
                    \Log::info('Resultado encontrado mas ainda não passou horário do sorteio - mantendo pendente', [
                        'aposta_id' => $aposta->id,
                        'comprovante_code' => $aposta->comprovante_code,
                        'data_hora_sorteio' => $dataHoraSorteio->format('Y-m-d H:i:s'),
                        'agora' => $agora->format('Y-m-d H:i:s'),
                    ]);
                }
            } else {
                // Se não encontrou resultado, verifica se já passou o horário do sorteio
                // Se ainda não passou ou está dentro da janela de 30 minutos, mantém pendente
                // (será processado quando o resultado for salvo pelo scraper)
                if ($agora->gte($dataHoraSorteio) && $agora->lte($dataHoraLimite)) {
                    // Está dentro da janela de 30 minutos após o sorteio
                    // Mantém pendente, será processado quando o resultado for salvo
                    \Log::info('Aposta aguardando resultado (dentro da janela de 30min)', [
                        'aposta_id' => $aposta->id,
                        'comprovante_code' => $aposta->comprovante_code,
                        'data_sorteio' => $dataFormatada,
                        'hora_sorteio' => $aposta->hora_sorteio,
                    ]);
                } else if ($agora->lt($dataHoraSorteio)) {
                    // Ainda não é hora do sorteio
                    \Log::info('Aposta aguardando horário do sorteio', [
                        'aposta_id' => $aposta->id,
                        'comprovante_code' => $aposta->comprovante_code,
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Log do erro mas não interrompe o fluxo
            \Log::error('Erro ao processar aposta automaticamente', [
                'aposta_id' => $aposta->id,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    /**
     * Normaliza a hora do sorteio para formato HH:MM:SS
     */
    private function normalizarHoraSorteio(?string $hora): ?string
    {
        if (empty($hora)) {
            return null;
        }

        // Se vier como "14", adiciona ":00:00"
        if (preg_match('/^\d{1,2}$/', $hora)) {
            return str_pad($hora, 2, '0', STR_PAD_LEFT) . ':00:00';
        }

        // Se vier como "14:00", adiciona ":00"
        if (preg_match('/^\d{1,2}:\d{2}$/', $hora)) {
            $partes = explode(':', $hora);
            return str_pad($partes[0], 2, '0', STR_PAD_LEFT) . ':' . str_pad($partes[1], 2, '0', STR_PAD_LEFT) . ':00';
        }

        // Se já vier completo "14:00:00", retorna como está
        if (preg_match('/^\d{1,2}:\d{2}:\d{2}$/', $hora)) {
            $partes = explode(':', $hora);
            return str_pad($partes[0], 2, '0', STR_PAD_LEFT) . ':' . 
                   str_pad($partes[1], 2, '0', STR_PAD_LEFT) . ':' . 
                   str_pad($partes[2], 2, '0', STR_PAD_LEFT);
        }

        return null;
    }

    /**
     * Debita saldo replicando a lógica dos jogos: bônus > balance > withdrawal.
     */
    private function debitarSaldo($wallet, float $valorTotal): void
    {
        // Debita saldo real: primeiro balance, depois balance_withdrawal
        $disponivel = (float) $wallet->balance + (float) $wallet->balance_withdrawal;
        if ($disponivel < $valorTotal) {
            throw new \RuntimeException('Saldo insuficiente');
        }

        $restante = $valorTotal;

        // Usa balance
        if ($wallet->balance > 0) {
            $usaBalance = min($wallet->balance, $restante);
            if ($usaBalance > 0) {
                $wallet->decrement('balance', $usaBalance);
                $restante -= $usaBalance;
            }
        }

        // Usa balance_withdrawal se ainda faltar
        if ($restante > 0 && $wallet->balance_withdrawal > 0) {
            $usaSaque = min($wallet->balance_withdrawal, $restante);
            if ($usaSaque > 0) {
                $wallet->decrement('balance_withdrawal', $usaSaque);
                $restante -= $usaSaque;
            }
        }

        if ($restante > 0) {
            throw new \RuntimeException('Saldo insuficiente');
        }
    }
    
    /**
     * Calcula a próxima quarta ou sábado às 20:00
     * Lógica:
     * - Se hoje é quarta ou sábado e ainda não passou das 19:59, retorna hoje
     * - Se hoje é quarta e já passou das 19:59, retorna o próximo sábado
     * - Se hoje é sábado e já passou das 19:59, retorna a próxima quarta
     * - Se hoje é outro dia, retorna a próxima quarta ou sábado (o que vier primeiro)
     */
    private function calcularProximaQuartaOuSabado(\Carbon\Carbon $dataBase, \Carbon\Carbon $agora): \Carbon\Carbon
    {
        $hoje = $agora->copy();
        $diaSemanaHoje = $hoje->dayOfWeek; // 0 = domingo, 3 = quarta, 6 = sábado
        $limiteHoje = $hoje->copy()->setTime(19, 59, 59);
        
        // Se hoje é quarta ou sábado e ainda não passou das 19:59
        if (($diaSemanaHoje === 3 || $diaSemanaHoje === 6) && $agora->lte($limiteHoje)) {
            return $hoje->copy()->setTime(20, 0, 0);
        }
        
        // Se hoje é quarta e já passou das 19:59, próxima é sábado
        if ($diaSemanaHoje === 3 && $agora->gt($limiteHoje)) {
            $proximoSabado = $hoje->copy()->addDays(3); // Quarta + 3 = Sábado
            return $proximoSabado->setTime(20, 0, 0);
        }
        
        // Se hoje é sábado e já passou das 19:59, próxima é quarta
        if ($diaSemanaHoje === 6 && $agora->gt($limiteHoje)) {
            $proximaQuarta = $hoje->copy()->addDays(4); // Sábado + 4 = Quarta
            return $proximaQuarta->setTime(20, 0, 0);
        }
        
        // Se hoje é outro dia, procura a próxima quarta ou sábado (o que vier primeiro)
        $data = $hoje->copy()->addDay(); // Começa do amanhã
        
        while (true) {
            $diaSemana = $data->dayOfWeek;
            
            if ($diaSemana === 3 || $diaSemana === 6) {
                return $data->copy()->setTime(20, 0, 0);
            }
            
            $data->addDay();
            
            // Segurança: não deve passar de 7 dias
            if ($data->diffInDays($hoje) > 7) {
                break;
            }
        }
        
        // Fallback: retorna a próxima quarta
        $proximaQuarta = $hoje->copy();
        while ($proximaQuarta->dayOfWeek !== 3) {
            $proximaQuarta->addDay();
        }
        return $proximaQuarta->setTime(20, 0, 0);
    }
}

