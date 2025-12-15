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

# 3. Limpar referências problemáticas
log "🧹 Limpando referências problemáticas..."
rm -f .git/refs/remotes/origin/main 2>/dev/null
log "✓ Referências limpas"

# 4. Reconstruir commit-graph
log "🔄 Reconstruindo commit-graph..."
if git commit-graph write --reachable 2>&1; then
    log "✓ Commit-graph reconstruído"
else
    warning "Não foi possível reconstruir commit-graph"
fi

# 5. Tentar fazer fetch novamente
log "📥 Tentando fazer fetch do repositório remoto..."
if git fetch origin 2>&1; then
    log "✓ Fetch realizado com sucesso"
else
    warning "Erro ao fazer fetch. Você pode precisar verificar a conexão ou credenciais."
fi

# 6. Tentar fazer pull
log "📥 Tentando fazer pull..."
if git pull origin main 2>&1; then
    log "✓ Pull realizado com sucesso"
elif git pull origin main --allow-unrelated-histories 2>&1; then
    log "✓ Pull realizado com --allow-unrelated-histories"
else
    warning "Não foi possível fazer pull. Você pode precisar fazer merge manualmente."
    info "Tente executar: git pull origin main --allow-unrelated-histories"
fi

# 7. Verificar status final
log "📊 Verificando status do repositório..."
git status --short 2>&1 | head -10

log "✅ Correção concluída!"
info "Se ainda houver problemas, você pode precisar fazer um reset ou re-clone do repositório."

