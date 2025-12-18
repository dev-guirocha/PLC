<?php

namespace App\Console\Commands;

use App\Models\BichoAposta;
use Illuminate\Console\Command;
use Carbon\Carbon;

class ReverterApostaBichoCommand extends Command
{
    protected $signature = 'bicho:reverter {codigo : Código da aposta (ex: BICH-WCPJWL)}';

    protected $description = 'Reverte uma aposta que foi processada incorretamente antes do horário do sorteio';

    public function handle()
    {
        $codigo = strtoupper($this->argument('codigo'));
        
        $this->info("🔄 Revertendo aposta: {$codigo}");
        $this->newLine();
        
        // Busca a aposta
        $aposta = BichoAposta::where('comprovante_code', $codigo)->first();
        
        if (!$aposta) {
            $this->error("❌ Aposta não encontrada com código: {$codigo}");
            return 1;
        }
        
        $this->info("✅ Aposta encontrada!");
        
        // Verifica se já passou o horário do sorteio
        if ($aposta->data_sorteio && $aposta->hora_sorteio) {
            $dataFormatada = $aposta->data_sorteio instanceof \Carbon\Carbon 
                ? $aposta->data_sorteio->format('Y-m-d')
                : $aposta->data_sorteio;
            
            $dataHoraSorteio = Carbon::parse($dataFormatada . ' ' . $aposta->hora_sorteio);
            $agora = Carbon::now();
            
            $this->info("⏰ Horário do sorteio: {$dataHoraSorteio->format('Y-m-d H:i:s')}");
            $this->info("⏰ Agora: {$agora->format('Y-m-d H:i:s')}");
            
            if ($agora->gte($dataHoraSorteio)) {
                $this->warn("⚠️  Já passou o horário do sorteio. A aposta não deve ser revertida.");
                if (!$this->confirm('Deseja continuar mesmo assim?', false)) {
                    return 0;
                }
            }
        }
        
        // Verifica o status atual
        $this->table(
            ['Campo', 'Valor'],
            [
                ['Status Atual', $aposta->resultado_status],
                ['Valor Ganho', 'R$ ' . number_format($aposta->valor_ganho ?? 0, 2, ',', '.')],
            ]
        );
        
        if ($aposta->resultado_status === 'pendente') {
            $this->info("ℹ️  Aposta já está pendente, não precisa reverter.");
            return 0;
        }
        
        // Se ganhou e foi creditado, precisa reverter o crédito
        if ($aposta->resultado_status === 'win' && $aposta->valor_ganho > 0) {
            $this->warn("⚠️  ATENÇÃO: Esta aposta foi marcada como ganhadora e teve R$ " . number_format($aposta->valor_ganho, 2, ',', '.') . " creditado!");
            $this->warn("⚠️  Ao reverter, esse valor será DEBITADO da carteira do usuário!");
            
            if (!$this->confirm('Deseja continuar e reverter o crédito?', false)) {
                return 0;
            }
            
            // Debita o valor ganho
            try {
                $user = $aposta->user;
                if ($user && $user->wallet) {
                    $user->wallet->decrement('balance_withdrawal', $aposta->valor_ganho);
                    $this->info("✅ Valor de R$ " . number_format($aposta->valor_ganho, 2, ',', '.') . " debitado da carteira.");
                }
            } catch (\Exception $e) {
                $this->error("❌ Erro ao debitar valor: " . $e->getMessage());
                return 1;
            }
        }
        
        // Reverte o status
        $aposta->resultado_status = 'pendente';
        $aposta->valor_ganho = 0;
        $aposta->save();
        
        $this->info("✅ Aposta revertida para 'pendente'!");
        $this->info("   A aposta será processada automaticamente quando o resultado for salvo após o horário do sorteio.");
        
        return 0;
    }
}
