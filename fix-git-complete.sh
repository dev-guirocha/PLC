#!/bin/bash

# ============================================
# Script de Correção Completa do Git
# Re-clona o repositório mantendo arquivos importantes
# ============================================

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

log() {
    echo -e "${GREEN}[$(date +'%Y-%m-%d %H:%M:%S')]${NC} $1"
}

warning() {
    echo -e "${YELLOW}[AVISO]${NC} $1"
}

error() {
    echo -e "${RED}[ERRO]${NC} $1"
}

info() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

# Verifica se está no diretório correto
if [ ! -f "artisan" ]; then
    error "Este script deve ser executado na raiz do projeto Laravel!"
    exit 1
fi

log "🔧 Iniciando correção completa do repositório Git..."

# 1. Obter URL do remote
REMOTE_URL=$(git config --get remote.origin.url)
if [ -z "$REMOTE_URL" ]; then
    error "URL do repositório remoto não encontrada!"
    exit 1
fi

info "URL remota: $REMOTE_URL"

# 2. Fazer backup de arquivos importantes
log "💾 Fazendo backup de arquivos importantes..."
BACKUP_DIR="/tmp/apostas_backup_$(date +%Y%m%d_%H%M%S)"
mkdir -p "$BACKUP_DIR"

# Arquivos e pastas importantes para backup
if [ -f ".env" ]; then
    cp .env "$BACKUP_DIR/.env"
    log "✓ .env backup"
fi

if [ -d "storage" ]; then
    cp -r storage "$BACKUP_DIR/storage"
    log "✓ storage backup"
fi

if [ -d "public/storage" ]; then
    cp -r public/storage "$BACKUP_DIR/public_storage" 2>/dev/null || true
    log "✓ public/storage backup"
fi

if [ -f "composer.lock" ]; then
    cp composer.lock "$BACKUP_DIR/composer.lock"
    log "✓ composer.lock backup"
fi

log "✓ Backup salvo em: $BACKUP_DIR"

# 3. Remover .git corrompido
log "🗑️  Removendo .git corrompido..."
rm -rf .git
log "✓ .git removido"

# 4. Re-clonar apenas o .git
log "📥 Re-clonando repositório..."
cd ..
CURRENT_DIR=$(basename "$(pwd)/apostas")
cd apostas

# Clonar em diretório temporário
TEMP_DIR="/tmp/apostas_git_temp_$(date +%Y%m%d_%H%M%S)"
git clone --bare "$REMOTE_URL" "$TEMP_DIR" 2>&1

if [ $? -ne 0 ]; then
    error "Falha ao clonar repositório!"
    exit 1
fi

# Mover .git para o diretório atual
mv "$TEMP_DIR" .git
rm -rf "$TEMP_DIR"

log "✓ Repositório clonado"

# 5. Configurar Git
log "⚙️  Configurando Git..."
git config core.bare false
git config core.worktree .
git reset --hard HEAD 2>&1 || warning "Reset hard falhou, tentando checkout..."

# 6. Tentar fazer checkout da branch main
log "🔄 Fazendo checkout da branch main..."
if git checkout main 2>&1; then
    log "✓ Checkout realizado"
elif git checkout -b main origin/main 2>&1; then
    log "✓ Branch main criada"
else
    # Última tentativa: reset hard para origin/main
    git fetch origin 2>&1
    git reset --hard origin/main 2>&1 || warning "Reset hard falhou"
fi

# 7. Restaurar arquivos importantes
log "📦 Restaurando arquivos importantes..."

if [ -f "$BACKUP_DIR/.env" ]; then
    cp "$BACKUP_DIR/.env" .env
    log "✓ .env restaurado"
fi

if [ -d "$BACKUP_DIR/storage" ]; then
    # Restaurar apenas se não existir ou se estiver vazio
    if [ ! -d "storage" ] || [ -z "$(ls -A storage 2>/dev/null)" ]; then
        cp -r "$BACKUP_DIR/storage"/* storage/ 2>/dev/null || true
        log "✓ storage restaurado"
    else
        warning "storage já existe, mantendo atual"
    fi
fi

if [ -d "$BACKUP_DIR/public_storage" ]; then
    if [ ! -d "public/storage" ]; then
        cp -r "$BACKUP_DIR/public_storage" public/storage 2>/dev/null || true
        log "✓ public/storage restaurado"
    fi
fi

# 8. Verificar status
log "📊 Verificando status..."
git status --short 2>&1 | head -10

log "✅ Correção concluída!"
info ""
info "Backup salvo em: $BACKUP_DIR"
info "Você pode removê-lo depois de verificar que tudo está funcionando."
info ""
info "Para verificar: git status"
info "Para fazer pull: git pull origin main"

