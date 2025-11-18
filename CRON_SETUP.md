# Configuração do Scraper Automático do Jogo do Bicho

## O que foi criado:

1. **Comando Laravel**: `php artisan bicho:scrape`
   - Executa o script Python `scrape_bicho.py`
   - Processa o JSON gerado
   - Salva os resultados no banco de dados

2. **Scheduler configurado**: Executa automaticamente nos horários:
   - A cada hora (hourly)
   - 09:05 (5 min após sorteio das 09h)
   - 11:05 (5 min após sorteio das 11h)
   - 14:05 (5 min após sorteio das 14h)
   - 16:05 (5 min após sorteio das 16h)
   - 18:05 (5 min após sorteio das 18h)
   - 20:05 (5 min após sorteio das 20h)
   - 21:05 (5 min após sorteio das 21h)

## Como configurar no servidor:

### 1. Adicionar ao crontab do servidor:

Execute no servidor:
```bash
crontab -e
```

Adicione esta linha (ajuste o caminho conforme necessário):
```bash
* * * * * cd /var/www/html/apostas && php artisan schedule:run >> /dev/null 2>&1
```

Isso executa o scheduler do Laravel a cada minuto (o Laravel decide quais tarefas executar).

### 2. Verificar se o Python está instalado:

```bash
python3 --version
# ou
python --version
```

### 3. Instalar dependências Python (se necessário):

```bash
pip3 install requests beautifulsoup4
# ou
pip install requests beautifulsoup4
```

### 4. Testar o comando manualmente:

```bash
cd /var/www/html/apostas
php artisan bicho:scrape
```

### 5. Verificar logs:

Os logs são salvos em:
```
storage/logs/bicho-scraper.log
```

## Verificar se está funcionando:

```bash
# Ver tarefas agendadas
php artisan schedule:list

# Executar manualmente
php artisan bicho:scrape

# Ver logs
tail -f storage/logs/bicho-scraper.log
```

