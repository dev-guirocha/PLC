<?php

namespace App\Services;

use App\Models\BichoAposta;
use App\Models\BichoResultado;
use Illuminate\Support\Facades\Log;

class BichoApostaValidatorService
{
    /**
     * Valida uma aposta contra um resultado
     * 
     * @param BichoAposta $aposta
     * @param BichoResultado $resultado
     * @return array ['ganhou' => bool, 'valor_ganho' => float, 'numeros_ganhadores' => array]
     */
    public function validarAposta(BichoAposta $aposta, BichoResultado $resultado): array
    {
        // Verifica se a aposta corresponde ao resultado (data, hora, tipo_sorteio)
        if (!$this->apostaCorrespondeAoResultado($aposta, $resultado)) {
            return [
                'ganhou' => false,
                'valor_ganho' => 0,
                'numeros_ganhadores' => [],
            ];
        }

        $numerosApostados = $aposta->numeros ?? [];
        $tipoAposta = strtoupper($aposta->tipo_aposta);
        $premio = (int) preg_replace('/[^0-9]/', '', $aposta->premio); // Extrai apenas números do prêmio
        
        $numerosGanhadores = [];
        $valorGanho = 0;

        // Obtém o número do resultado baseado no prêmio (1º, 2º, 3º, etc.)
        $numeroResultado = $this->obterNumeroDoPremio($resultado, $premio);
        
        if (empty($numeroResultado)) {
            return [
                'ganhou' => false,
                'valor_ganho' => 0,
                'numeros_ganhadores' => [],
            ];
        }

        // Extrai o número do resultado (remove o animal se houver formato "1338-10")
        $numeroResultadoLimpo = $this->extrairNumero($numeroResultado);

        // Valida cada número apostado
        foreach ($numerosApostados as $numeroApostado) {
            $numeroApostadoLimpo = $this->normalizarNumero($numeroApostado, $tipoAposta);
            
            if ($this->numeroGanhou($numeroApostadoLimpo, $numeroResultadoLimpo, $tipoAposta)) {
                $numerosGanhadores[] = $numeroApostado;
                
                // Calcula o valor ganho baseado no tipo de aposta e multiplicador
                $multiplicador = $this->obterMultiplicador($tipoAposta, $premio);
                $valorGanho += $aposta->valor_por_numero * $multiplicador;
            }
        }

        return [
            'ganhou' => !empty($numerosGanhadores),
            'valor_ganho' => round($valorGanho, 2),
            'numeros_ganhadores' => $numerosGanhadores,
        ];
    }

    /**
     * Verifica se a aposta corresponde ao resultado (mesma data, hora e tipo de sorteio)
     */
    private function apostaCorrespondeAoResultado(BichoAposta $aposta, BichoResultado $resultado): bool
    {
        // Compara data do sorteio
        if ($aposta->data_sorteio && $resultado->data_resultado) {
            $dataAposta = \Carbon\Carbon::parse($aposta->data_sorteio)->format('Y-m-d');
            $dataResultado = \Carbon\Carbon::parse($resultado->data_resultado)->format('Y-m-d');
            
            if ($dataAposta !== $dataResultado) {
                return false;
            }
        }

        // Compara hora do sorteio
        if ($aposta->hora_sorteio && $resultado->hora_resultado) {
            $horaAposta = $this->normalizarHora($aposta->hora_sorteio);
            $horaResultado = $this->normalizarHora($resultado->hora_resultado);
            
            if ($horaAposta !== $horaResultado) {
                return false;
            }
        }

        // Compara tipo de sorteio
        if ($aposta->tipo_sorteio !== $resultado->tipo_sorteio) {
            return false;
        }

        return true;
    }

    /**
     * Obtém o número do resultado baseado no prêmio (1º, 2º, 3º, etc.)
     */
    private function obterNumeroDoPremio(BichoResultado $resultado, int $premio): string
    {
        // Se o prêmio for 1, pega o 1º lugar, se for 2, pega o 2º lugar, etc.
        $campoNumero = "resultado_{$premio}_numero";
        
        if ($premio >= 1 && $premio <= 7 && isset($resultado->$campoNumero)) {
            return $resultado->$campoNumero ?? '';
        }

        // Se não encontrar, retorna o 1º lugar por padrão
        return $resultado->resultado_1_numero ?? '';
    }

    /**
     * Extrai apenas o número do resultado (remove animal se houver formato "1338-10")
     */
    private function extrairNumero(string $numeroCompleto): string
    {
        // Se vier no formato "1338-10", pega apenas "1338"
        if (strpos($numeroCompleto, '-') !== false) {
            return explode('-', $numeroCompleto)[0];
        }
        
        return $numeroCompleto;
    }

    /**
     * Normaliza o número apostado baseado no tipo de aposta
     * Ex: Se apostou "10" em MILHAR, vira "0010"
     */
    private function normalizarNumero(string $numero, string $tipoAposta): string
    {
        $numero = trim($numero);
        
        switch (strtoupper($tipoAposta)) {
            case 'MILHAR':
                // Garante 4 dígitos (ex: 10 -> 0010, 1338 -> 1338)
                return str_pad($numero, 4, '0', STR_PAD_LEFT);
                
            case 'CENTENA':
                // Garante 3 dígitos (ex: 10 -> 010, 338 -> 338)
                return str_pad($numero, 3, '0', STR_PAD_LEFT);
                
            case 'DEZENA':
                // Garante 2 dígitos (ex: 5 -> 05, 38 -> 38)
                return str_pad($numero, 2, '0', STR_PAD_LEFT);
                
            case 'UNIDADE':
                // Garante 1 dígito (ex: 5 -> 5, 10 -> 0)
                return substr(str_pad($numero, 1, '0', STR_PAD_LEFT), -1);
                
            default:
                return $numero;
        }
    }

    /**
     * Verifica se o número apostado ganhou baseado no tipo de aposta
     */
    private function numeroGanhou(string $numeroApostado, string $numeroResultado, string $tipoAposta): bool
    {
        $numeroResultadoNormalizado = $this->normalizarNumero($numeroResultado, $tipoAposta);
        
        switch (strtoupper($tipoAposta)) {
            case 'MILHAR':
                // Milhar: compara os 4 últimos dígitos
                $ultimos4Resultado = substr(str_pad($numeroResultadoNormalizado, 4, '0', STR_PAD_LEFT), -4);
                return $numeroApostado === $ultimos4Resultado;
                
            case 'CENTENA':
                // Centena: compara os 3 últimos dígitos
                $ultimos3Resultado = substr(str_pad($numeroResultadoNormalizado, 3, '0', STR_PAD_LEFT), -3);
                return $numeroApostado === $ultimos3Resultado;
                
            case 'DEZENA':
                // Dezena: compara os 2 últimos dígitos
                $ultimos2Resultado = substr(str_pad($numeroResultadoNormalizado, 2, '0', STR_PAD_LEFT), -2);
                return $numeroApostado === $ultimos2Resultado;
                
            case 'UNIDADE':
                // Unidade: compara o último dígito
                $ultimoDigitoResultado = substr($numeroResultadoNormalizado, -1);
                return $numeroApostado === $ultimoDigitoResultado;
                
            default:
                return false;
        }
    }

    /**
     * Obtém o multiplicador de ganho baseado no tipo de aposta e prêmio
     * Valores aproximados do jogo do bicho (podem ser ajustados)
     */
    private function obterMultiplicador(string $tipoAposta, int $premio): float
    {
        // Multiplicadores base (podem ser configuráveis)
        $multiplicadores = [
            'MILHAR' => [
                1 => 4000,  // 1º prêmio milhar paga 4000x
                2 => 2000,  // 2º prêmio milhar paga 2000x
                3 => 1000,  // 3º prêmio milhar paga 1000x
            ],
            'CENTENA' => [
                1 => 600,   // 1º prêmio centena paga 600x
                2 => 300,   // 2º prêmio centena paga 300x
                3 => 150,   // 3º prêmio centena paga 150x
            ],
            'DEZENA' => [
                1 => 60,    // 1º prêmio dezena paga 60x
                2 => 30,    // 2º prêmio dezena paga 30x
                3 => 15,    // 3º prêmio dezena paga 15x
            ],
            'UNIDADE' => [
                1 => 5,     // 1º prêmio unidade paga 5x
                2 => 2.5,   // 2º prêmio unidade paga 2.5x
                3 => 1.5,   // 3º prêmio unidade paga 1.5x
            ],
        ];

        $tipo = strtoupper($tipoAposta);
        $premioIndex = min($premio, 3); // Limita a 3 prêmios

        return $multiplicadores[$tipo][$premioIndex] ?? 1;
    }

    /**
     * Normaliza hora para comparação (formato HH:MM)
     */
    private function normalizarHora($hora): string
    {
        if (is_string($hora)) {
            // Se vier como "14:00:00", pega apenas "14:00"
            if (strpos($hora, ':') !== false) {
                $partes = explode(':', $hora);
                return str_pad($partes[0], 2, '0', STR_PAD_LEFT) . ':' . str_pad($partes[1] ?? '00', 2, '0', STR_PAD_LEFT);
            }
            // Se vier como "14", adiciona ":00"
            return str_pad($hora, 2, '0', STR_PAD_LEFT) . ':00';
        }
        
        return '00:00';
    }

    /**
     * Processa todas as apostas pendentes para um resultado específico
     * IMPORTANTE: Só processa apostas cujo horário do sorteio já passou
     */
    public function processarApostasParaResultado(BichoResultado $resultado): array
    {
        $processadas = 0;
        $ganhadoras = 0;
        $totalGanho = 0;

        // Busca apostas pendentes que correspondem a este resultado
        $apostas = BichoAposta::where('resultado_status', 'pendente')
            ->where(function ($query) use ($resultado) {
                // Filtra por data, hora e tipo de sorteio
                if ($resultado->data_resultado) {
                    $query->whereDate('data_sorteio', $resultado->data_resultado);
                }
                if ($resultado->hora_resultado) {
                    $horaNormalizada = $this->normalizarHora($resultado->hora_resultado);
                    $query->where(function ($q) use ($horaNormalizada) {
                        $q->whereTime('hora_sorteio', 'like', $horaNormalizada . '%')
                          ->orWhereNull('hora_sorteio');
                    });
                }
                if ($resultado->tipo_sorteio) {
                    $query->where('tipo_sorteio', $resultado->tipo_sorteio);
                }
            })
            ->get();

        // Filtra apenas apostas cujo horário do sorteio já passou
        // Mas processa imediatamente se o resultado já existe (mesmo dentro da janela de 30min)
        $agora = \Carbon\Carbon::now();
        $apostas = $apostas->filter(function ($aposta) use ($agora) {
            if (!$aposta->data_sorteio || !$aposta->hora_sorteio) {
                return false;
            }
            
            try {
                // Pega apenas a data (sem hora) para evitar problemas de parse
                $dataFormatada = $aposta->data_sorteio instanceof \Carbon\Carbon 
                    ? $aposta->data_sorteio->format('Y-m-d')
                    : $aposta->data_sorteio;
                
                $dataHoraSorteio = \Carbon\Carbon::parse($dataFormatada . ' ' . $aposta->hora_sorteio);
                // Processa se já passou o horário do sorteio (ou está dentro da janela de 30min)
                // Se o resultado existe, processa imediatamente
                return $agora->gte($dataHoraSorteio);
            } catch (\Exception $e) {
                return false;
            }
        });

        foreach ($apostas as $aposta) {
            $validacao = $this->validarAposta($aposta, $resultado);
            
            $aposta->resultado_status = $validacao['ganhou'] ? 'win' : 'lose';
            $aposta->valor_ganho = $validacao['valor_ganho'];
            
            if ($validacao['ganhou']) {
                $ganhadoras++;
                $totalGanho += $validacao['valor_ganho'];
                
                // Credita o valor ganho na carteira do usuário
                $this->creditarGanho($aposta, $validacao['valor_ganho']);
            }
            
            $aposta->save();
            $processadas++;
        }

        return [
            'processadas' => $processadas,
            'ganhadoras' => $ganhadoras,
            'total_ganho' => $totalGanho,
        ];
    }

    /**
     * Credita o valor ganho na carteira do usuário
     */
    public function creditarGanho(BichoAposta $aposta, float $valorGanho): void
    {
        try {
            $user = $aposta->user;
            if (!$user || !$user->wallet) {
                Log::warning("Usuário ou carteira não encontrada para aposta {$aposta->id}");
                return;
            }

            // Credita na carteira de saque (balance_withdrawal)
            $user->wallet->increment('balance_withdrawal', $valorGanho);
            
            Log::info("Valor ganho creditado", [
                'aposta_id' => $aposta->id,
                'user_id' => $user->id,
                'valor' => $valorGanho,
            ]);
        } catch (\Exception $e) {
            Log::error("Erro ao creditar ganho", [
                'aposta_id' => $aposta->id,
                'erro' => $e->getMessage(),
            ]);
        }
    }
}

