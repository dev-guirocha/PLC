@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 text-white">
    <h1 class="text-2xl font-bold mb-4">Comprovantes - Jogo do Bicho</h1>

    <div id="lista" class="space-y-3"></div>

    <div id="vazio" class="hidden text-gray-300 text-sm">Nenhum comprovante encontrado.</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const lista = document.getElementById('lista');
    const vazio = document.getElementById('vazio');

    const token = localStorage.getItem('token') || sessionStorage.getItem('token');
    fetch('/api/bicho/apostas', {
        headers: {
            'Accept': 'application/json',
            ...(token ? { 'Authorization': 'Bearer ' + token } : {})
        }
    })
    .then(async resp => {
        const data = await resp.json().catch(() => ({}));
        if (resp.status === 401) {
            lista.innerHTML = '<div class="text-sm text-red-300">Faça login para ver os comprovantes.</div>';
            return;
        }
        if (!resp.ok || !Array.isArray(data.data)) {
            lista.innerHTML = '<div class="text-sm text-red-300">Erro ao carregar comprovantes.</div>';
            return;
        }

        if (data.data.length === 0) {
            vazio.classList.remove('hidden');
            return;
        }

        lista.innerHTML = data.data.map(item => `
            <div class="p-4 rounded-lg border" style="border-color: var(--ci-primary-color); background-color: var(--card-color);">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-white">Comprovante: ${item.comprovante_code}</span>
                    <span class="text-xs text-gray-300">${item.created_at ?? ''}</span>
                </div>
                <p class="text-sm text-gray-300">Origem: <span class="text-white font-semibold">${item.origem}</span></p>
                <p class="text-sm text-gray-300">Tipo: <span class="text-white font-semibold">${item.tipo_sorteio} - ${item.tipo_aposta}</span></p>
                <p class="text-sm text-gray-300">Prêmio: <span class="text-white font-semibold">${item.premio}</span></p>
                <p class="text-sm text-gray-300">Números: <span class="text-white font-semibold">${(item.numeros || []).join(', ')}</span></p>
                <p class="text-sm text-gray-300">Valor total: <span class="text-white font-semibold">R$ ${Number(item.valor_total).toFixed(2)}</span></p>
                <p class="text-sm text-gray-300">Status: <span class="text-white font-semibold">${item.status}</span></p>
            </div>
        `).join('');
    })
    .catch(() => {
        lista.innerHTML = '<div class="text-sm text-red-300">Erro ao carregar comprovantes.</div>';
    });
});
</script>
@endsection

