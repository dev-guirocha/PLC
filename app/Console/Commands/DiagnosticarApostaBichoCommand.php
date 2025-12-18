<?php

namespace App\Console\Commands;

use App\Models\BichoAposta;
use App\Models\BichoResultado;
use App\Services\BichoApostaValidatorService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class DiagnosticarApostaBichoCommand extends Command
{
    protected $signature = 'bicho:diagnosticar {codigo : Código da aposta (ex: BICH-9A6HBC)}';

    protected $description = 'Diagnostica e processa uma aposta específica do jogo do bicho';

    public function handle()
    {
        $codigo = strtoupper($this->argument('codigo'));
        
        $this->info("🔍 Diagnosticando aposta: {$codigo}");
        $this->newLine();
        
        // Busca a aposta
        $aposta = BichoAposta::where('comprovante_code', $codigo)->first();
        
        if (!$aposta) {
            $this->error("❌ Aposta não encontrada com código: {$codigo}");
            return 1;
        }
        
        $this->info("✅ Aposta encontrada!");
        $this->table(
            ['Campo', 'Valor'],
            [
                ['ID', $aposta->id],
                ['Código', $aposta->comprovante_code],
                ['Usuário ID', $aposta->user_id],
                ['Origem', $aposta->origem],
                ['Tipo Sorteio', $aposta->tipo_sorteio],
                ['Tipo Aposta', $aposta->tipo_aposta],
                ['Prêmio', $aposta->premio],
                ['Data Sorteio', $aposta->data_sorteio ? $aposta->data_sorteio->format('Y-m-d') : 'N/A'],
                ['Hora Sorteio', $aposta->hora_sorteio ?? 'N/A'],
                ['Números', implode(', ', $aposta->numeros ?? [])],
                ['Valor Total', 'R$ ' . number_format($aposta->valor_total, 2, ',', '.')],
                ['Status', $aposta->status],
                ['Resultado Status', $aposta->resultado_status],
                ['Valor Ganho', 'R$ ' . number_format($aposta->valor_ganho ?? 0, 2, ',', '.')],
                ['Criada em', $aposta->created_at->format('Y-m-d H:i:s')],
            ]
        );
        
        $this->newLine();
        
        // Verifica se já passou o horário do sorteio
        if ($aposta->data_sorteio && $aposta->hora_sorteio) {
            try {
                // Pega apenas a data (sem hora) e concatena com a hora do sorteio
                $dataFormatada = $aposta->data_sorteio instanceof \Carbon\Carbon 
                    ? $aposta->data_sorteio->format('Y-m-d')
                    : $aposta->data_sorteio;
                $dataHoraSorteio = Carbon::parse($dataFormatada . ' ' . $aposta->hora_sorteio);
                $agora = Carbon::now();
                
                $this->info("⏰ Horário do sorteio: {$dataHoraSorteio->format('Y-m-d H:i:s')}");
                $this->info("⏰ Agora: {$agora->format('Y-m-d H:i:s')}");
                
                if ($agora->lt($dataHoraSorteio)) {
                    $this->warn("⚠️  Ainda não passou o horário do sorteio!");
                    return 0;
                } else {
                    $this->info("✅ Já passou o horário do sorteio.");
                }
            } catch (\Exception $e) {
                $this->error("❌ Erro ao processar data/hora: " . $e->getMessage());
                return 1;
            }
        } else {
            $this->warn("⚠️  Data ou hora do sorteio não definida!");
        }
        
        $this->newLine();
        
        // Busca resultado correspondente
        $this->info("🔍 Buscando resultado correspondente...");
        
        if (!$aposta->data_sorteio || !$aposta->hora_sorteio || !$aposta->tipo_sorteio) {
            $this->error("❌ Dados insuficientes para buscar resultado (data, hora ou tipo_sorteio faltando)");
            return 1;
        }
        
        // Normaliza hora
        $horaNormalizada = $this->normalizarHora($aposta->hora_sorteio);
        $this->info("   Hora normalizada: {$horaNormalizada}");
        
        $resultado = BichoResultado::whereDate('data_resultado', $aposta->data_sorteio)
            ->where('hora_resultado', 'like', $horaNormalizada . '%')
            ->where('tipo_sorteio', $aposta->tipo_sorteio)
            ->first();
        
        if (!$resultado) {
            $this->error("❌ Resultado não encontrado!");
            $this->newLine();
            $this->info("🔍 Buscando resultados próximos...");
            
            // Busca resultados do mesmo dia
            $resultadosDia = BichoResultado::whereDate('data_resultado', $aposta->data_sorteio)
                ->get();
            
            if ($resultadosDia->count() > 0) {
                $this->info("   Encontrados {$resultadosDia->count()} resultados para esta data:");
                foreach ($resultadosDia as $r) {
                    $this->line("   - Data: {$r->data_resultado}, Hora: {$r->hora_resultado}, Tipo: {$r->tipo_sorteio}");
                }
            } else {
                $this->warn("   Nenhum resultado encontrado para a data: {$aposta->data_sorteio}");
            }
            
            $this->newLine();
            $this->info("💡 Sugestão: Execute 'php artisan bicho:scrape' para buscar resultados atualizados.");
            return 1;
        }
        
        $this->info("✅ Resultado encontrado!");
        $this->table(
            ['Campo', 'Valor'],
            [
                ['ID', $resultado->id],
                ['Data', $resultado->data_resultado->format('Y-m-d')],
                ['Hora', $resultado->hora_resultado],
                ['Tipo Sorteio', $resultado->tipo_sorteio],
                ['1º Lugar', $resultado->resultado_1_numero . ' - ' . $resultado->resultado_1_animal],
                ['2º Lugar', $resultado->resultado_2_numero . ' - ' . $resultado->resultado_2_animal],
                ['3º Lugar', $resultado->resultado_3_numero . ' - ' . $resultado->resultado_3_animal],
            ]
        );
        
        $this->newLine();
        
        // Valida a aposta
        $this->info("🎲 Validando aposta contra o resultado...");
        $validator = new BichoApostaValidatorService();
        $validacao = $validator->validarAposta($aposta, $resultado);
        
        $this->table(
            ['Item', 'Valor'],
            [
                ['Ganhou?', $validacao['ganhou'] ? '✅ SIM' : '❌ NÃO'],
                ['Valor Ganho', 'R$ ' . number_format($validacao['valor_ganho'], 2, ',', '.')],
                ['Números Ganhadores', !empty($validacao['numeros_ganhadores']) ? implode(', ', $validacao['numeros_ganhadores']) : 'Nenhum'],
            ]
        );
        
        // Mostra detalhes da validação para debug
        $this->newLine();
        $this->info("📊 Explicação detalhada da validação:");
        $premioNumero = (int) preg_replace('/[^0-9]/', '', $aposta->premio);
        $numeroResultado = $this->obterNumeroDoPremio($resultado, $premioNumero);
        $numeroResultadoLimpo = $this->extrairNumero($numeroResultado);
        
        $tipoAposta = strtoupper($aposta->tipo_aposta);
        $dezenaResultado = $this->calcularDezena($numeroResultadoLimpo, $tipoAposta);
        
        $this->line("");
        $this->line("   🎯 Tipo de aposta: {$aposta->tipo_aposta}");
        $this->line("   🏆 Prêmio escolhido: {$aposta->premio} ({$premioNumero}º lugar)");
        $this->line("   📋 Número completo do {$premioNumero}º lugar: {$numeroResultado}");
        $this->line("   🔢 Número limpo (sem animal): {$numeroResultadoLimpo}");
        
        if ($tipoAposta === 'DEZENA') {
            $this->line("   ✂️  Dezena extraída (últimos 2 dígitos): {$dezenaResultado}");
        } elseif ($tipoAposta === 'CENTENA') {
            $this->line("   ✂️  Centena extraída (últimos 3 dígitos): {$dezenaResultado}");
        } elseif ($tipoAposta === 'MILHAR') {
            $this->line("   ✂️  Milhar extraído (últimos 4 dígitos): {$dezenaResultado}");
        } elseif ($tipoAposta === 'UNIDADE') {
            $this->line("   ✂️  Unidade extraída (último dígito): {$dezenaResultado}");
        }
        
        $this->line("");
        $this->line("   📝 Números apostados: " . implode(', ', $aposta->numeros ?? []));
        $this->line("");
        
        // Mostra comparação número por número
        $this->info("   🔍 Comparação número por número:");
        $numerosApostados = $aposta->numeros ?? [];
        foreach ($numerosApostados as $numeroApostado) {
            $numeroNormalizado = $this->normalizarNumeroParaComparacao($numeroApostado, $tipoAposta);
            $ganhou = ($numeroNormalizado === $dezenaResultado);
            $status = $ganhou ? '✅ GANHOU' : '❌ Não ganhou';
            $this->line("      • Apostou: {$numeroApostado} (normalizado: {$numeroNormalizado}) → {$status}");
        }
        
        $this->line("");
        if (!$validacao['ganhou']) {
            $this->warn("   ❌ Nenhum número apostado corresponde à {$tipoAposta} do resultado ({$dezenaResultado})");
            $this->line("   💡 Para ganhar em {$aposta->tipo_aposta}, você precisa acertar os últimos dígitos do número do {$premioNumero}º lugar");
        } else {
            $this->info("   ✅ Pelo menos um número apostado corresponde à {$tipoAposta} do resultado!");
        }
        
        // Se a aposta ainda está pendente, processa
        if ($aposta->resultado_status === 'pendente') {
            $this->newLine();
            $this->info("🔄 Processando aposta...");
            $aposta->resultado_status = $validacao['ganhou'] ? 'win' : 'lose';
            $aposta->valor_ganho = $validacao['valor_ganho'];
            $aposta->save();
            
            if ($validacao['ganhou']) {
                $validator->creditarGanho($aposta, $validacao['valor_ganho']);
                $this->info("✅ Aposta processada e valor creditado!");
            } else {
                $this->info("✅ Aposta processada (não ganhou).");
            }
        } else {
            $this->newLine();
            $this->info("ℹ️  Aposta já foi processada anteriormente (status: {$aposta->resultado_status})");
        }
        
        return 0;
    }
    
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
    
    private function obterNumeroDoPremio(BichoResultado $resultado, int $premio): string
    {
        $campoNumero = "resultado_{$premio}_numero";
        
        if ($premio >= 1 && $premio <= 7 && isset($resultado->$campoNumero)) {
            return $resultado->$campoNumero ?? '';
        }

        return $resultado->resultado_1_numero ?? '';
    }
    
    private function extrairNumero(string $numeroCompleto): string
    {
        if (strpos($numeroCompleto, '-') !== false) {
            return explode('-', $numeroCompleto)[0];
        }
        
        return $numeroCompleto;
    }
    
    private function calcularDezena(string $numero, string $tipoAposta): string
    {
        switch (strtoupper($tipoAposta)) {
            case 'MILHAR':
                return substr(str_pad($numero, 4, '0', STR_PAD_LEFT), -4);
            case 'CENTENA':
                return substr(str_pad($numero, 3, '0', STR_PAD_LEFT), -3);
            case 'DEZENA':
                return substr(str_pad($numero, 2, '0', STR_PAD_LEFT), -2);
            case 'UNIDADE':
                return substr($numero, -1);
            default:
                return $numero;
        }
    }
    
    private function normalizarNumeroParaComparacao(string $numero, string $tipoAposta): string
    {
        $numero = trim($numero);
        
        switch (strtoupper($tipoAposta)) {
            case 'MILHAR':
                return str_pad($numero, 4, '0', STR_PAD_LEFT);
            case 'CENTENA':
                return str_pad($numero, 3, '0', STR_PAD_LEFT);
            case 'DEZENA':
                return str_pad($numero, 2, '0', STR_PAD_LEFT);
            case 'UNIDADE':
                return substr(str_pad($numero, 1, '0', STR_PAD_LEFT), -1);
            default:
                return $numero;
        }
    }
}
