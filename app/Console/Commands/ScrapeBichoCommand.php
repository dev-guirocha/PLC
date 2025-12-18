<?php

namespace App\Console\Commands;

use App\Models\BichoResultado;
use App\Services\BichoApostaValidatorService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ScrapeBichoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bicho:scrape';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Executa o scraper do jogo do bicho e salva os resultados no banco de dados';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🎲 Iniciando scraper do Jogo do Bicho...');
        
        // Caminho do script Python
        $scriptPath = base_path('scrape_bicho.py');
        
        // Verifica se o script existe
        if (!file_exists($scriptPath)) {
            $this->error("❌ Script não encontrado: {$scriptPath}");
            return 1;
        }
        
        // Tenta encontrar o Python (python3 ou python)
        $pythonPath = null;
        $possiblePaths = ['python3', 'python', '/usr/bin/python3', '/usr/bin/python'];
        
        foreach ($possiblePaths as $path) {
            $output = [];
            $returnVar = 0;
            exec(escapeshellcmd($path) . ' --version 2>&1', $output, $returnVar);
            if ($returnVar === 0) {
                $pythonPath = $path;
                break;
            }
        }
        
        if (!$pythonPath) {
            $this->error("❌ Python não encontrado. Instale Python 3 no servidor.");
            return 1;
        }
        
        $this->info("🐍 Usando Python: {$pythonPath}");
        
        // Executa o script Python
        $this->info("🔄 Executando script Python...");
        $output = [];
        $returnVar = 0;
        
        $command = escapeshellcmd($pythonPath) . ' ' . escapeshellarg($scriptPath) . ' 2>&1';
        exec($command, $output, $returnVar);
        
        if ($returnVar !== 0) {
            $this->error("❌ Erro ao executar script Python:");
            $this->error(implode("\n", $output));
            return 1;
        }
        
        $this->info("✅ Script Python executado com sucesso!");
        
        // Lê o arquivo JSON gerado
        $jsonPath = base_path('bicho_resultados.json');
        
        if (!file_exists($jsonPath)) {
            $this->error("❌ Arquivo JSON não encontrado: {$jsonPath}");
            return 1;
        }
        
        $jsonContent = file_get_contents($jsonPath);
        $data = json_decode($jsonContent, true);
        
        if (!$data || !isset($data['resultados'])) {
            $this->error("❌ Erro ao ler ou processar JSON");
            return 1;
        }
        
        $this->info("📊 Processando resultados...");
        
        // Processa e salva no banco
        $dataResultado = $data['data'] ?? Carbon::today()->format('Y-m-d');
        $salvos = 0;
        $atualizados = 0;
        
        DB::beginTransaction();
        
        try {
            foreach ($data['resultados'] as $resultado) {
                $hora = str_pad($resultado['hora'], 2, '0', STR_PAD_LEFT);
                $tipoSorteio = $resultado['tipo_sorteio'] ?? null;
                $resultadosArray = $resultado['resultados'] ?? [];
                
                // Verifica se já existe resultado para esta data, hora e tipo
                $existente = BichoResultado::whereDate('data_resultado', $dataResultado)
                    ->where('hora_resultado', $hora . ':00:00')
                    ->where('tipo_sorteio', $tipoSorteio)
                    ->first();
                
                // Prepara os dados
                $dados = [
                    'data_resultado' => $dataResultado,
                    'hora_resultado' => $hora . ':00:00',
                    'tipo_sorteio' => $tipoSorteio,
                ];
                
                // Preenche os 7 lugares
                for ($i = 1; $i <= 7; $i++) {
                    $resultadoItem = $resultadosArray[$i - 1] ?? null;
                    
                    $dados["resultado_{$i}_lugar"] = $resultadoItem['lugar'] ?? $i;
                    $dados["resultado_{$i}_numero"] = $resultadoItem['numero'] ?? '';
                    $dados["resultado_{$i}_animal"] = $resultadoItem['animal'] ?? '';
                }
                
                if ($existente) {
                    // Atualiza existente
                    $existente->update($dados);
                    $atualizados++;
                } else {
                    // Cria novo
                    BichoResultado::create($dados);
                    $salvos++;
                }
            }
            
            DB::commit();
            
            $this->info("✅ Processamento concluído!");
            $this->info("   📝 Novos registros: {$salvos}");
            $this->info("   🔄 Registros atualizados: {$atualizados}");
            $this->info("   📅 Data: {$dataResultado}");
            
            // Processa apostas pendentes para os resultados salvos/atualizados
            $this->info("🎲 Processando apostas pendentes...");
            $validator = new BichoApostaValidatorService();
            $apostasProcessadas = 0;
            $apostasGanhadoras = 0;
            $totalGanho = 0;
            
            foreach ($data['resultados'] as $resultado) {
                $hora = str_pad($resultado['hora'], 2, '0', STR_PAD_LEFT);
                $tipoSorteio = $resultado['tipo_sorteio'] ?? null;
                
                $resultadoModel = BichoResultado::whereDate('data_resultado', $dataResultado)
                    ->where('hora_resultado', $hora . ':00:00')
                    ->where('tipo_sorteio', $tipoSorteio)
                    ->first();
                
                if ($resultadoModel) {
                    $processamento = $validator->processarApostasParaResultado($resultadoModel);
                    $apostasProcessadas += $processamento['processadas'];
                    $apostasGanhadoras += $processamento['ganhadoras'];
                    $totalGanho += $processamento['total_ganho'];
                }
            }
            
            if ($apostasProcessadas > 0) {
                $this->info("✅ Apostas processadas!");
                $this->info("   📊 Total processadas: {$apostasProcessadas}");
                $this->info("   🎉 Apostas ganhadoras: {$apostasGanhadoras}");
                $this->info("   💰 Total ganho: R$ " . number_format($totalGanho, 2, ',', '.'));
            } else {
                $this->info("   ℹ️  Nenhuma aposta pendente encontrada para os resultados salvos.");
            }
            
            return 0;
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("❌ Erro ao salvar no banco: " . $e->getMessage());
            return 1;
        }
    }
}

