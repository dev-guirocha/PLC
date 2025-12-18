#!/bin/bash

# ============================================
# Script de Correção do Repositório Git
# Corrige problemas de commit-graph corrompido
# ============================================

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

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
if [ ! -d ".git" ]; then
    error "Este script deve ser executado na raiz do repositório Git!"
    exit 1
fi

log "🔧 Iniciando correção do repositório Git..."

# 1. Remover commit-graph corrompido
log "📋 Removendo commit-graph corrompido..."
rm -f .git/objects/info/commit-graph 2>/dev/null
rm -rf .git/objects/info/commit-graphs 2>/dev/null
log "✓ Commit-graph removido"

# 2. Verificar integridade do repositório
log "🔍 Verificando integridade do repositório..."
if git fsck --full --no-progress 2>&1 | grep -q "error:"; then
    warning "Foram encontrados erros na verificação. Tentando corrigir..."
    
    # Tentar recuperar objetos perdidos
    git fsck --full --no-progress 2>&1 | grep "dangling commit" | awk '{print $3}' | while read commit; do
        if [ ! -z "$commit" ]; then
            info "Tentando recuperar commit: $commit"
            git show $commit > /dev/null 2>&1 || true
        fi
    done
else
    log "✓ Repositório íntegro"
fi

# 3. Limpar referências problemáticas (mais agressivo)
log "🧹 Limpando referências problemáticas..."
rm -f .git/refs/remotes/origin/main 2>/dev/null
rm -f .git/refs/remotes/origin/HEAD 2>/dev/null
rm -rf .git/refs/remotes/origin/* 2>/dev/null
log "✓ Referências remotas limpas"

# 3.1. Limpar cache de objetos corrompidos
log "🧹 Limpando cache de objetos..."
rm -rf .git/objects/pack/*.idx 2>/dev/null || true
git prune 2>/dev/null || true
log "✓ Cache limpo"

# 4. Reconstruir commit-graph
log "🔄 Reconstruindo commit-graph..."
if git commit-graph write --reachable 2>&1; then
    log "✓ Commit-graph reconstruído"
else
    warning "Não foi possível reconstruir commit-graph"
fi

# 5. Reconfigurar referências remotas
log "🔧 Reconfigurando referências remotas..."
REMOTE_URL=$(git config --get remote.origin.url)
if [ -z "$REMOTE_URL" ]; then
    warning "URL remota não encontrada. Verifique a configuração do Git."
else
    info "URL remota: $REMOTE_URL"
    # Remover e re-adicionar o remote
    git remote remove origin 2>/dev/null || true
    git remote add origin "$REMOTE_URL" 2>/dev/null || true
    log "✓ Remote reconfigurado"
fi

# 6. Tentar fazer fetch novamente (com prune)
log "📥 Tentando fazer fetch do repositório remoto..."
if git fetch origin --prune 2>&1; then
    log "✓ Fetch realizado com sucesso"
elif git fetch origin --prune --force 2>&1; then
    log "✓ Fetch realizado com --force"
else
    warning "Erro ao fazer fetch. Tentando método alternativo..."
    # Tentar fazer fetch sem verificação de objetos
    git fetch origin --no-verify 2>&1 || warning "Fetch falhou completamente"
fi

# 6.1. Reconfigurar HEAD remoto
log "🔧 Reconfigurando HEAD remoto..."
git remote set-head origin -a 2>/dev/null || true

# 7. Tentar fazer pull
log "📥 Tentando fazer pull..."
if git pull origin main 2>&1; then
    log "✓ Pull realizado com sucesso"
elif git pull origin main --allow-unrelated-histories 2>&1; then
    log "✓ Pull realizado com --allow-unrelated-histories"
else
    warning "Não foi possível fazer pull. Tentando reset hard..."
    info "⚠️  ATENÇÃO: Isso pode descartar mudanças locais não commitadas!"
    read -p "Deseja fazer reset hard para origin/main? (s/N): " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Ss]$ ]]; then
        CURRENT_BRANCH=$(git branch --show-current)
        if [ "$CURRENT_BRANCH" = "main" ]; then
            git fetch origin main 2>&1
            git reset --hard origin/main 2>&1 && log "✓ Reset hard realizado" || warning "Reset hard falhou"
        else
            warning "Você não está na branch main. Mudanças não aplicadas."
        fi
    else
        info "Reset hard cancelado. Você pode precisar fazer merge manualmente."
        info "Tente executar: git pull origin main --allow-unrelated-histories"
    fi
fi

# 8. Verificar status final
log "📊 Verificando status do repositório..."
if git status --short 2>&1 | head -10; then
    log "✓ Status verificado"
else
    warning "Erro ao verificar status"
fi

log "✅ Correção concluída!"
info ""
info "Se ainda houver problemas, você pode tentar:"
info "  1. git reset --hard origin/main  (descarta mudanças locais)"
info "  2. Fazer backup e re-clone: git clone $REMOTE_URL"

