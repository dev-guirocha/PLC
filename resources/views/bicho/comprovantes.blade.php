<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Comprovantes - Jogo do Bicho</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @php $custom = \Helper::getCustom() @endphp
    <style>
        body {
            background-color: {{ $custom['background_geral'] ?? '#002008' }};
            color: {{ $custom['text_color'] ?? '#ffffff' }};
            font-family: {{ $custom['font_family_default'] ?? "'Roboto Condensed', sans-serif" }};
        }
        .comp-card {
            background-color: {{ $custom['card_color'] ?? '#1e1e1e' }};
            border: 1px solid {{ $custom['ci-primary-color'] ?? '#03fc77' }};
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(3,252,119,0.12);
            color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};
        }
        .status-pill {
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .status-paid {
            background: rgba(3,252,119,0.15);
            color: {{ $custom['ci-primary-color'] ?? '#03fc77' }};
        }
        .status-pending {
            background: rgba(255,184,0,0.18);
            color: #f9d16f;
        }
        .grid-comp {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 12px;
        }
    </style>
</head>
<body>
<div class="max-w-5xl mx-auto px-4 py-8 text-white">
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="text-sm text-gray-300">Histórico</p>
            <h1 class="text-2xl font-bold">Comprovantes do Jogo do Bicho</h1>
        </div>
        <span class="badge">📄 Últimas apostas</span>
    </div>

    <div id="loading" class="text-sm text-gray-300">Carregando comprovantes...</div>
    <div id="erro" class="hidden text-sm text-red-300"></div>
    <div id="vazio" class="hidden text-sm text-gray-300">Nenhum comprovante encontrado.</div>
    <div id="lista" class="grid-comp mt-4"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const lista = document.getElementById('lista');
    const vazio = document.getElementById('vazio');
    const loading = document.getElementById('loading');
    const erro = document.getElementById('erro');

    const token = localStorage.getItem('token') || sessionStorage.getItem('token');
    fetch('/api/bicho/apostas', {
        headers: {
            'Accept': 'application/json',
            ...(token ? { 'Authorization': 'Bearer ' + token } : {})
        }
    })
    .then(async resp => {
        const data = await resp.json().catch(() => ({}));
        loading.classList.add('hidden');

        if (resp.status === 401) {
            erro.classList.remove('hidden');
            erro.textContent = 'Faça login para ver os comprovantes.';
            return;
        }
        if (!resp.ok || !Array.isArray(data.data)) {
            erro.classList.remove('hidden');
            erro.textContent = data.error || 'Erro ao carregar comprovantes.';
            return;
        }

        if (data.data.length === 0) {
            vazio.classList.remove('hidden');
            return;
        }

        lista.innerHTML = data.data.map(item => {
            const statusClass = (item.status || '').toLowerCase() === 'pago' ? 'status-paid' : 'status-pending';
            const numeros = (item.numeros || []).join(', ');
            const res = (item.resultado_status || 'pendente').toLowerCase();
            const resLabel = res === 'win' ? 'Ganhou' : (res === 'lose' ? 'Perdeu' : 'Pendente');
            const valorGanho = Number(item.valor_ganho || 0).toFixed(2);
            
            // Formata a data: de "2025-12-07T00:03:44.000000Z" para "07/12/2025 - 00:03"
            let dataFormatada = '';
            if (item.created_at) {
                try {
                    const data = new Date(item.created_at);
                    const dia = String(data.getDate()).padStart(2, '0');
                    const mes = String(data.getMonth() + 1).padStart(2, '0');
                    const ano = data.getFullYear();
                    const hora = String(data.getHours()).padStart(2, '0');
                    const minutos = String(data.getMinutes()).padStart(2, '0');
                    dataFormatada = `${dia}/${mes}/${ano} - ${hora}:${minutos}`;
                } catch (e) {
                    dataFormatada = item.created_at;
                }
            }
            
            return `
                <div class="comp-card">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="text-xs text-gray-400">Comprovante</p>
                            <p class="text-lg font-bold">${item.comprovante_code}</p>
                        </div>
                        <span class="status-pill ${statusClass}">${item.status ?? ''}</span>
                    </div>
                    <p class="text-sm text-gray-300">Origem: <span class="text-white font-semibold">${item.origem}</span></p>
                    <p class="text-sm text-gray-300">Tipo: <span class="text-white font-semibold">${item.tipo_sorteio} - ${item.tipo_aposta}</span></p>
                    <p class="text-sm text-gray-300">Prêmio: <span class="text-white font-semibold">${item.premio}</span></p>
                    <p class="text-sm text-gray-300">Números: <span class="text-white font-semibold">${numeros}</span></p>
                    <p class="text-sm text-gray-300">Valor total: <span class="text-white font-semibold">R$ ${Number(item.valor_total).toFixed(2)}</span></p>
                    <p class="text-sm text-gray-300">Resultado: <span class="text-white font-semibold">${resLabel}</span> ${res === 'win' ? `(R$ ${valorGanho})` : ''}</p>
                    <p class="text-xs text-gray-400 mt-2">${dataFormatada}</p>
                </div>
            `;
        }).join('');
    })
    .catch(() => {
        loading.classList.add('hidden');
        erro.classList.remove('hidden');
        erro.textContent = 'Erro ao carregar comprovantes.';
    });
});
</script>
</body>
</html>

