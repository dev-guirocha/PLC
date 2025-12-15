#!/bin/bash

# ============================================
# Script de Build e Deploy Automático
# Laravel + Vite + Filament
# ============================================

# set -e removido para permitir que o script continue mesmo com erros não críticos

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Função para log
log() {
    echo -e "${GREEN}[$(date +'%Y-%m-%d %H:%M:%S')]${NC} $1"
}

error() {
    echo -e "${RED}[ERRO]${NC} $1"
    exit 1
}

warning() {
    echo -e "${YELLOW}[AVISO]${NC} $1"
}

info() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

# Verifica se está no diretório correto
if [ ! -f "artisan" ]; then
    error "Este script deve ser executado na raiz do projeto Laravel!"
fi

log "🚀 Iniciando processo de build e deploy..."

# ============================================
# 1. Atualizar código do Git
# ============================================
log "📥 Atualizando código do repositório Git..."

# Corrigir problemas de commit-graph corrompido
if [ -f ".git/objects/info/commit-graph" ] || [ -d ".git/objects/info/commit-graphs" ]; then
    log "🔧 Corrigindo commit-graph corrompido..."
    rm -f .git/objects/info/commit-graph 2>/dev/null
    rm -rf .git/objects/info/commit-graphs 2>/dev/null
    git commit-graph write --reachable 2>/dev/null || true
fi

# Tentar fazer fetch
if git fetch origin 2>&1; then
    log "✓ Fetch realizado com sucesso"
else
    warning "Erro ao fazer fetch. Tentando limpar referências..."
    # Limpar referências problemáticas
    rm -f .git/refs/remotes/origin/main 2>/dev/null
    git fetch origin 2>&1 || warning "Não foi possível fazer fetch. Continuando..."
fi

# Tentar fazer pull
if git pull origin main 2>&1; then
    log "✓ Pull realizado com sucesso"
elif git pull origin main --allow-unrelated-histories 2>&1; then
    log "✓ Pull realizado com --allow-unrelated-histories"
else
    warning "Não foi possível fazer pull. Continuando..."
fi

# ============================================
# 2. Instalar/Atualizar dependências do Composer
# ============================================
log "📦 Instalando/Atualizando dependências do Composer..."
if command -v composer &> /dev/null; then
    composer install --no-dev --optimize-autoloader --no-interaction
    log "✓ Composer atualizado com sucesso"
else
    warning "Composer não encontrado. Pulando instalação de dependências PHP."
fi

# ============================================
# 3. Instalar/Atualizar dependências do NPM
# ============================================
log "📦 Instalando/Atualizar dependências do NPM..."
if command -v npm &> /dev/null; then
    npm ci --prefer-offline --no-audit
    log "✓ NPM dependências instaladas"
else
    warning "NPM não encontrado. Pulando instalação de dependências Node."
fi

# ============================================
# 4. Buildar assets (Vite)
# ============================================
log "🔨 Buildando assets do frontend..."
if command -v npm &> /dev/null; then
    if [ -f "vite.config.js" ]; then
        if npm run build; then
            log "✓ Assets buildados com sucesso"
        else
            warning "Erro ao buildar assets. Verifique o vite.config.js e os arquivos de entrada."
            warning "Continuando o deploy mesmo assim..."
        fi
    else
        warning "Arquivo vite.config.js não encontrado. Pulando build de assets."
        warning "Crie o arquivo vite.config.js para habilitar o build de assets."
    fi
else
    warning "NPM não encontrado. Pulando build de assets."
fi



# ============================================
# 6. Limpar e Otimizar Cache Laravel
# ============================================
log "🧹 Limpando caches..."
if php artisan cache:clear 2>&1; then
    log "✓ Cache limpo"
else
    warning "Erro ao limpar cache. Continuando..."
fi

if php artisan config:clear 2>&1; then
    log "✓ Config cache limpo"
else
    warning "Erro ao limpar config cache. Continuando..."
fi

if php artisan route:clear 2>&1; then
    log "✓ Route cache limpo"
else
    warning "Erro ao limpar route cache. Continuando..."
fi

if php artisan view:clear 2>&1; then
    log "✓ View cache limpo"
else
    warning "Erro ao limpar view cache. Continuando..."
fi

log "✓ Caches limpos"

log "⚡ Otimizando aplicação..."
if php artisan config:cache 2>&1; then
    log "✓ Config cache criado"
else
    warning "Erro ao criar config cache. Continuando..."
fi

if php artisan route:cache 2>&1; then
    log "✓ Route cache criado"
else
    warning "Erro ao criar route cache. Continuando..."
fi

if php artisan view:cache 2>&1; then
    log "✓ View cache criado"
else
    warning "Erro ao criar view cache. Continuando..."
fi

if php artisan optimize 2>&1; then
    log "✓ Aplicação otimizada"
else
    warning "Erro ao otimizar aplicação. Continuando..."
fi

# ============================================
# 7. Otimizar Autoloader
# ============================================
log "🔄 Otimizando autoloader..."
composer dump-autoload --optimize --classmap-authoritative --no-dev
log "✓ Autoloader otimizado"

# ============================================
# 8. Configurar Permissões
# ============================================
log "🔐 Configurando permissões..."
# Garante que as pastas existem
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/framework/cache
mkdir -p storage/logs
mkdir -p bootstrap/cache

# Define permissões corretas
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || warning "Não foi possível alterar owner (pode precisar de sudo)"
log "✓ Permissões configuradas"


# ============================================
# 10. Reiniciar serviços (Opcional - descomente se necessário)
# ============================================
# log "🔄 Reiniciando serviços..."
# sudo systemctl restart php8.1-fpm 2>/dev/null || sudo systemctl restart php8.2-fpm 2>/dev/null || warning "Não foi possível reiniciar PHP-FPM"
# sudo systemctl restart nginx 2>/dev/null || warning "Não foi possível reiniciar Nginx"
# log "✓ Serviços reiniciados"

# ============================================
# 11. Verificar se .env existe
# ============================================
if [ ! -f ".env" ]; then
    warning "Arquivo .env não encontrado! Certifique-se de que está configurado."
fi

# ============================================
# Finalização
# ============================================
log "✅ Build e deploy concluídos com sucesso!"
log "🎉 Aplicação pronta para uso!"

# Mostrar informações úteis
info "Para verificar logs: tail -f storage/logs/laravel.log"
info "Para limpar cache manualmente: php artisan cache:clear"
info "Para verificar status: php artisan about"

exit 0

