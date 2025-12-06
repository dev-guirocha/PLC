<?php

namespace App\Http\Controllers\Api\Bicho;

use App\Http\Controllers\Controller;
use App\Models\BichoAposta;
use App\Models\User;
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

    /**
     * Lista comprovantes (apostas) do usuário autenticado.
     */
    public function index(Request $request): JsonResponse
    {
        $apostas = BichoAposta::where('user_id', $request->user()->id)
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

        // Valida saldo
        $saldoDisponivel = (float) $wallet->balance + (float) $wallet->balance_bonus + (float) $wallet->balance_withdrawal;
        if ($saldoDisponivel < $valorTotal) {
            return response()->json([
                'error' => 'Saldo insuficiente para realizar a aposta.',
                'saldo_disponivel' => number_format($saldoDisponivel, 2, ',', '.'),
            ], 400);
        }

        try {
            $aposta = DB::transaction(function () use ($user, $wallet, $validated, $numeros, $valorTotal, $valorPorNumero) {
                $this->debitarSaldo($wallet, $valorTotal);

                return BichoAposta::create([
                    'user_id' => $user->id,
                    'origem' => $validated['origem'],
                    'tipo_sorteio' => $validated['tipo_sorteio'],
                    'tipo_aposta' => $validated['tipo_aposta'],
                    'premio' => $validated['premio'],
                    'horario' => $validated['horario'] ?? null,
                    'numeros' => $numeros,
                    'tipo_valor' => $validated['tipo_valor'],
                    'valor' => $validated['valor'],
                    'valor_por_numero' => $valorPorNumero,
                    'valor_total' => $valorTotal,
                    'status' => 'pago',
                    'comprovante_code' => $this->gerarComprovante(),
                ]);
            });
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Erro ao registrar a aposta.'], 500);
        }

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
     * Debita saldo replicando a lógica dos jogos: bônus > balance > withdrawal.
     */
    private function debitarSaldo($wallet, float $valorTotal): void
    {
        $restante = $valorTotal;

        if ($wallet->balance_bonus > 0) {
            $usaBonus = min($wallet->balance_bonus, $restante);
            if ($usaBonus > 0) {
                $wallet->decrement('balance_bonus', $usaBonus);
                $restante -= $usaBonus;
            }
        }

        if ($restante > 0 && $wallet->balance > 0) {
            $usaBalance = min($wallet->balance, $restante);
            if ($usaBalance > 0) {
                $wallet->decrement('balance', $usaBalance);
                $restante -= $usaBalance;
            }
        }

        if ($restante > 0 && $wallet->balance_withdrawal > 0) {
            $usaSaque = min($wallet->balance_withdrawal, $restante);
            if ($usaSaque > 0) {
                $wallet->decrement('balance_withdrawal', $usaSaque);
                $restante -= $usaSaque;
            }
        }

        if ($restante > 0) {
            // fallback: se algo mudou no meio da transação
            throw new \RuntimeException('Saldo insuficiente');
        }
    }
}

