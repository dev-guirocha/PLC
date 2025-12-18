#!/bin/bash

# ============================================
# Correção Rápida do Git - Para casos graves
# Execute este script quando houver "bad object"
# ============================================

echo "🔧 Corrigindo repositório Git..."

# 1. Remover tudo que está corrompido
echo "📋 Removendo arquivos corrompidos..."
rm -f .git/objects/info/commit-graph
rm -rf .git/objects/info/commit-graphs
rm -f .git/refs/remotes/origin/HEAD
rm -rf .git/refs/remotes/origin/*

# 2. Salvar URL do remote antes de remover
REMOTE_URL=$(git config --get remote.origin.url)
echo "📍 URL remota: $REMOTE_URL"

# 3. Remover e re-adicionar remote
echo "🔧 Reconfigurando remote..."
git remote remove origin 2>/dev/null || true
git remote add origin "$REMOTE_URL"

# 4. Fazer fetch forçado
echo "📥 Fazendo fetch..."
git fetch origin --prune --force

# 5. Reconfigurar HEAD
git remote set-head origin -a 2>/dev/null || true

# 6. Fazer reset hard para origin/main (CUIDADO: descarta mudanças locais)
echo "⚠️  Fazendo reset hard para origin/main..."
echo "   (Isso descartará mudanças locais não commitadas)"
CURRENT_BRANCH=$(git branch --show-current)
if [ "$CURRENT_BRANCH" = "main" ]; then
    git reset --hard origin/main
    echo "✅ Reset concluído!"
else
    echo "⚠️  Você não está na branch main. Branch atual: $CURRENT_BRANCH"
    echo "   Execute: git checkout main && git reset --hard origin/main"
fi

echo ""
echo "✅ Correção concluída!"
echo "📊 Status atual:"
git status

