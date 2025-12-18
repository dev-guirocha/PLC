<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Executa o scraper do jogo do bicho a cada hora
        // Os horários típicos do jogo do bicho são: 09h, 11h, 14h, 16h, 18h, 20h, 21h
        $schedule->command('bicho:scrape')
            ->hourly()
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/bicho-scraper.log'));
        
        // Executa também em horários específicos (5 minutos após cada sorteio)
        $schedule->command('bicho:scrape')
            ->dailyAt('09:05')
            ->withoutOverlapping();
            
        $schedule->command('bicho:scrape')
            ->dailyAt('11:05')
            ->withoutOverlapping();
            
        $schedule->command('bicho:scrape')
            ->dailyAt('14:05')
            ->withoutOverlapping();
            
        $schedule->command('bicho:scrape')
            ->dailyAt('16:05')
            ->withoutOverlapping();
            
        $schedule->command('bicho:scrape')
            ->dailyAt('18:05')
            ->withoutOverlapping();
            
        $schedule->command('bicho:scrape')
            ->dailyAt('20:05')
            ->withoutOverlapping();
            
        $schedule->command('bicho:scrape')
            ->dailyAt('21:05')
            ->withoutOverlapping();
        
        // Processa apostas pendentes automaticamente a cada 10 minutos
        // Isso garante que apostas sejam processadas mesmo se algum resultado foi perdido
        $schedule->command('bicho:processar-apostas')
            ->everyTenMinutes()
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/bicho-apostas.log'));
        
        // Processa todas as apostas pendentes uma vez por dia (backup)
        $schedule->command('bicho:processar-apostas --todas')
            ->dailyAt('02:00')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/bicho-apostas-backup.log'));
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
