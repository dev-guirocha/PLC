#!/bin/bash

# ============================================
# Corrige .git/config que virou diretório
# ============================================

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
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

if [ ! -d ".git" ]; then
    error "Diretório .git não encontrado!"
    exit 1
fi

log "🔧 Corrigindo .git/config..."

# Verificar se .git/config é um diretório
if [ -d ".git/config" ]; then
    warning ".git/config é um diretório! Removendo..."
    rm -rf .git/config
    log "✓ Diretório .git/config removido"
fi

# Verificar se .git/config existe como arquivo
if [ ! -f ".git/config" ]; then
    log "📝 Recriando .git/config..."
    
    # Obter URL do remote se possível
    REMOTE_URL=""
    if [ -f ".git/remotes/origin/url" ]; then
        REMOTE_URL=$(cat .git/remotes/origin/url 2>/dev/null)
    fi
    
    # Se não encontrou, tentar obter de outra forma
    if [ -z "$REMOTE_URL" ] && [ -d ".git/refs/remotes/origin" ]; then
        # Tentar obter do último commit ou de variável de ambiente
        REMOTE_URL="${GIT_REMOTE_URL:-}"
    fi
    
    # Criar .git/config básico
    cat > .git/config << EOF
[core]
	repositoryformatversion = 0
	filemode = true
	bare = false
	logallrefupdates = true
EOF

    # Adicionar remote se tiver URL
    if [ ! -z "$REMOTE_URL" ]; then
        log "📍 Configurando remote: $REMOTE_URL"
        git remote add origin "$REMOTE_URL" 2>/dev/null || git remote set-url origin "$REMOTE_URL" 2>/dev/null
    else
        warning "URL do remote não encontrada. Configure manualmente com:"
        warning "  git remote add origin <URL>"
    fi
    
    log "✓ .git/config recriado"
else
    log "✓ .git/config já existe como arquivo"
fi

# Verificar outros arquivos importantes do .git
log "🔍 Verificando estrutura do .git..."

if [ ! -f ".git/HEAD" ]; then
    log "📝 Criando .git/HEAD..."
    echo "ref: refs/heads/main" > .git/HEAD
fi

# Verificar se há problemas com outros arquivos
if [ -d ".git/objects/info" ]; then
    if [ -d ".git/objects/info/commit-graph" ]; then
        warning "Removendo commit-graph corrompido..."
        rm -rf .git/objects/info/commit-graph
    fi
fi

# Tentar fazer fetch
log "📥 Tentando fazer fetch..."
if git fetch origin 2>&1; then
    log "✓ Fetch realizado com sucesso"
else
    warning "Fetch falhou. Verifique a URL do remote."
    info "Execute: git remote -v"
fi

# Tentar fazer checkout
log "🔄 Tentando fazer checkout..."
if git checkout main 2>&1; then
    log "✓ Checkout realizado"
elif git checkout -b main origin/main 2>&1; then
    log "✓ Branch main criada"
else
    warning "Checkout falhou. Você pode precisar configurar o remote manualmente."
fi

log "✅ Correção concluída!"
info ""
info "Verifique o status: git status"
info "Se precisar configurar o remote: git remote add origin <URL>"

