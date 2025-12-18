<?php

namespace App\Console\Commands;

use App\Models\BichoAposta;
use App\Models\BichoResultado;
use App\Services\BichoApostaValidatorService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class ProcessarApostasBichoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bicho:processar-apostas {--data= : Data do sorteio (Y-m-d)} {--todas : Processa todas as apostas pendentes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Processa apostas pendentes do jogo do bicho contra os resultados disponíveis';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🎲 Processando apostas pendentes do Jogo do Bicho...');
        
        $validator = new BichoApostaValidatorService();
        $dataFiltro = $this->option('data');
        $processarTodas = $this->option('todas');
        
        // Se chamado sem parâmetros, processa apenas apostas com resultados disponíveis
        if ($processarTodas) {
            // Processa todas as apostas pendentes
            $apostas = BichoAposta::where('resultado_status', 'pendente')->get();
            $this->info("📊 Encontradas {$apostas->count()} apostas pendentes");
            
            $processadas = 0;
            $ganhadoras = 0;
            $totalGanho = 0;
            
            $agora = \Carbon\Carbon::now();
            
            foreach ($apostas as $aposta) {
                // Verifica se já passou o horário do sorteio
                if ($aposta->data_sorteio && $aposta->hora_sorteio) {
                    try {
                        $dataHoraSorteio = \Carbon\Carbon::parse($aposta->data_sorteio . ' ' . $aposta->hora_sorteio);
                        // Se ainda não passou o horário, pula esta aposta
                        if ($agora->lt($dataHoraSorteio)) {
                            continue;
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }
                
                // Busca resultado correspondente
                $resultado = $this->buscarResultadoParaAposta($aposta);
                
                if ($resultado) {
                    $validacao = $validator->validarAposta($aposta, $resultado);
                    
                    $aposta->resultado_status = $validacao['ganhou'] ? 'win' : 'lose';
                    $aposta->valor_ganho = $validacao['valor_ganho'];
                    
                    if ($validacao['ganhou']) {
                        $ganhadoras++;
                        $totalGanho += $validacao['valor_ganho'];
                        
                        // Credita o valor ganho
                        $validator->creditarGanho($aposta, $validacao['valor_ganho']);
                    }
                    
                    $aposta->save();
                    $processadas++;
                }
            }
            
            $this->info("✅ Processamento concluído!");
            $this->info("   📊 Total processadas: {$processadas}");
            $this->info("   🎉 Apostas ganhadoras: {$ganhadoras}");
            $this->info("   💰 Total ganho: R$ " . number_format($totalGanho, 2, ',', '.'));
            
        } elseif ($dataFiltro) {
            // Processa apostas de uma data específica
            $resultados = BichoResultado::whereDate('data_resultado', $dataFiltro)->get();
            $this->info("📅 Processando resultados da data: {$dataFiltro}");
            $this->info("   📊 Encontrados {$resultados->count()} resultados");
            
            $processadas = 0;
            $ganhadoras = 0;
            $totalGanho = 0;
            
            foreach ($resultados as $resultado) {
                $processamento = $validator->processarApostasParaResultado($resultado);
                $processadas += $processamento['processadas'];
                $ganhadoras += $processamento['ganhadoras'];
                $totalGanho += $processamento['total_ganho'];
            }
            
            $this->info("✅ Processamento concluído!");
            $this->info("   📊 Total processadas: {$processadas}");
            $this->info("   🎉 Apostas ganhadoras: {$ganhadoras}");
            $this->info("   💰 Total ganho: R$ " . number_format($totalGanho, 2, ',', '.'));
            
        } else {
            // Processa apenas apostas com resultados disponíveis (modo automático)
            $this->info("🔄 Processando apostas pendentes com resultados disponíveis...");
            
            // Busca todos os resultados disponíveis
            $resultados = BichoResultado::whereDate('data_resultado', '>=', \Carbon\Carbon::today()->subDays(7))
                ->orderBy('data_resultado', 'desc')
                ->orderBy('hora_resultado', 'desc')
                ->get();
            
            $this->info("   📊 Encontrados {$resultados->count()} resultados disponíveis");
            
            $processadas = 0;
            $ganhadoras = 0;
            $totalGanho = 0;
            
            // Processa apostas para cada resultado
            foreach ($resultados as $resultado) {
                $processamento = $validator->processarApostasParaResultado($resultado);
                $processadas += $processamento['processadas'];
                $ganhadoras += $processamento['ganhadoras'];
                $totalGanho += $processamento['total_ganho'];
            }
            
            if ($processadas > 0) {
                $this->info("✅ Processamento concluído!");
                $this->info("   📊 Total processadas: {$processadas}");
                $this->info("   🎉 Apostas ganhadoras: {$ganhadoras}");
                $this->info("   💰 Total ganho: R$ " . number_format($totalGanho, 2, ',', '.'));
            } else {
                $this->info("   ℹ️  Nenhuma aposta pendente encontrada para processar.");
            }
        }
        
        return 0;
    }
    
    /**
     * Busca resultado correspondente para uma aposta
     */
    private function buscarResultadoParaAposta(BichoAposta $aposta): ?BichoResultado
    {
        if (!$aposta->data_sorteio || !$aposta->hora_sorteio || !$aposta->tipo_sorteio) {
            return null;
        }
        
        $horaNormalizada = $this->normalizarHora($aposta->hora_sorteio);
        
        return BichoResultado::whereDate('data_resultado', $aposta->data_sorteio)
            ->where('hora_resultado', 'like', $horaNormalizada . '%')
            ->where('tipo_sorteio', $aposta->tipo_sorteio)
            ->first();
    }
    
    /**
     * Normaliza hora para comparação
     */
    private function normalizarHora($hora): string
    {
        if (is_string($hora)) {
            if (strpos($hora, ':') !== false) {
                $partes = explode(':', $hora);
                return str_pad($partes[0], 2, '0', STR_PAD_LEFT) . ':' . str_pad($partes[1] ?? '00', 2, '0', STR_PAD_LEFT);
            }
            return str_pad($hora, 2, '0', STR_PAD_LEFT) . ':00';
        }
        return '00:00';
    }
    
}

