/**
 * minerador.js - Standalone Logic for Grant Miner
 * Versão com schema correto do Supabase
 */

const SUPABASE_URL = 'https://sdprxvhewkjgdaujzuzg.supabase.co';
const SUPABASE_ANON_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InNkcHJ4dmhld2tqZ2RhdWp6dXpnIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NzUwNDIyMTgsImV4cCI6MjA5MDYxODIxOH0.NartkX-GLZZPYAZaJ7RQXImu0SvIdtLqXh3pO5vo7zc';

// n8n Webhooks (Production URLs)
const N8N_SCAN_WEBHOOK = 'https://n8n.srv1348547.hstgr.cloud/webhook/grant-scan';
const N8N_GENERATE_WEBHOOK = 'https://n8n.srv1348547.hstgr.cloud/webhook/grant-generate';

document.addEventListener('DOMContentLoaded', () => {
    fetchEditais();

    document.getElementById('btn-run-scan').addEventListener('click', runManualScan);
    document.getElementById('search-input').addEventListener('input', (e) => filterEditais(e.target.value.toLowerCase()));
});

async function fetchEditais() {
    try {
        const response = await fetch(`${SUPABASE_URL}/rest/v1/editais?select=*&order=created_at.desc`, {
            headers: {
                'apikey': SUPABASE_ANON_KEY,
                'Authorization': `Bearer ${SUPABASE_ANON_KEY}`
            }
        });
        const data = await response.json();
        renderEditais(data);
    } catch (err) {
        showToast('Erro ao carregar editais', 'danger');
    }
}

function renderEditais(editais) {
    const grid = document.getElementById('editais-grid');

    // Filtro rigoroso: Ignorar editais expirados
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const validEditais = editais.filter(e => {
        if (!e.prazo) return true; // Fluxo contínuo
        // Se a data é interpretada em UTC, ajustamos para garantir segurança
        const prazoParts = e.prazo.split('-'); // ex: 2026-05-10
        if (prazoParts.length === 3) {
            const prazoDate = new Date(prazoParts[0], prazoParts[1] - 1, prazoParts[2]);
            return prazoDate >= today;
        }
        return true;
    });

    if (!validEditais || validEditais.length === 0) {
        grid.innerHTML = `<div style="grid-column: 1/-1; text-align: center; padding: 60px; color: var(--on-surface-variant);">
            <div style="font-size: 48px; margin-bottom: 16px;">📭</div>
            <p style="font-size: 16px;">Nenhuma oportunidade no radar no momento.</p>
            <p style="font-size: 13px; margin-top: 8px;">Editais vencidos foram ocultados.</p>
        </div>`;
        return;
    }

    grid.innerHTML = validEditais.map(edital => {
        const areaTag = edital.areas || 'Geral';
        const tagColor = getTagColor(areaTag);

        return `
        <div class="edital-card" data-title="${(edital.titulo || '').toLowerCase()}">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <span class="edital-tag" style="background: ${tagColor.bg}; color: ${tagColor.fg};">${areaTag}</span>
                <a href="${edital.link}" target="_blank" rel="noopener" style="color: var(--primary); text-decoration: none; font-size: 12px; font-weight: 700;">VER EDITAL 🔗</a>
            </div>
            <h3 style="font-size: 1.1rem; line-height: 1.4; margin: 0;">${edital.titulo}</h3>
            <p style="font-size: 13px; color: var(--on-surface-variant); margin: 0;">🏢 ${edital.instituicao || '—'}</p>
            
            ${edital.resumo ? `<p style="font-size: 13px; color: #e2e8f0; margin: 12px 0 0; line-height: 1.5; border-left: 2px solid var(--primary); padding-left: 8px;">${edital.resumo}</p>` : ''}
            
            ${edital.documentacoes ? `<div style="margin-top: 12px; padding: 10px; background: rgba(0,0,0,0.25); border-radius: 6px; border: 1px solid var(--outline-variant);">
                <strong style="font-size: 12px; color: var(--primary); display: block; margin-bottom: 4px;">📂 Documentações Necessárias:</strong>
                <p style="font-size: 12px; color: var(--on-surface-variant); margin: 0; line-height: 1.4;">${edital.documentacoes}</p>
            </div>` : ''}

            ${edital.observacoes ? `<p style="font-size: 12px; color: var(--on-surface-variant); margin: 10px 0 0; opacity: 0.8;">💡 ${edital.observacoes}</p>` : ''}
            
            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Prazo</span>
                    <span class="info-value">${edital.prazo ? new Date(edital.prazo).toLocaleDateString('pt-BR') : 'Fluxo Contínuo'}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Valor Máx.</span>
                    <span class="info-value">${edital.valor || '—'}</span>
                </div>
            </div>
            
            <button class="btn btn-primary" style="width: 100%; margin-top: 8px;" onclick="requestProject(this, '${edital.id}', '${edital.titulo.replace(/'/g, "\\'")}')">
                ✨ Tenho Interesse
            </button>
        </div>`;
    }).join('');
}

function getTagColor(area) {
    const colors = {
        'Social': { bg: 'rgba(74, 222, 128, 0.12)', fg: '#4ade80' },
        'Credenciamento': { bg: 'rgba(251, 191, 36, 0.12)', fg: '#fbbf24' },
        'Doação': { bg: 'rgba(96, 165, 250, 0.12)', fg: '#60a5fa' },
        'Licitação': { bg: 'rgba(192, 132, 252, 0.12)', fg: '#c084fc' },
        'Dispensa de Licitação': { bg: 'rgba(251, 146, 60, 0.12)', fg: '#fb923c' },
    };
    return colors[area] || { bg: 'rgba(85, 181, 255, 0.12)', fg: '#55b5ff' };
}

function filterEditais(query) {
    const cards = document.querySelectorAll('.edital-card');
    cards.forEach(card => {
        card.style.display = card.dataset.title.includes(query) ? '' : 'none';
    });
}

async function runManualScan() {
    const btn = document.getElementById('btn-run-scan');
    btn.disabled = true;
    btn.innerText = '🔍 Varrendo bases...';

    try {
        const res = await fetch(N8N_SCAN_WEBHOOK, { method: 'POST', mode: 'no-cors' });
        showToast('Varredura solicitada! Recarregando em 5s...', 'success');
        setTimeout(() => {
            fetchEditais();
            btn.disabled = false;
            btn.innerText = '🔄 Forçar Nova Varredura';
        }, 5000);
    } catch (err) {
        showToast('Varredura solicitada (modo offline). Recarregando dados...', 'success');
        fetchEditais();
        btn.disabled = false;
        btn.innerText = '🔄 Forçar Nova Varredura';
    }
}

async function requestProject(btn, editalId, titulo) {
    btn.disabled = true;
    btn.innerText = '⏳ Criando Solicitação...';

    try {
        const res = await fetch(`${SUPABASE_URL}/rest/v1/solicitacoes_projetos`, {
            method: 'POST',
            headers: {
                'apikey': SUPABASE_ANON_KEY,
                'Authorization': `Bearer ${SUPABASE_ANON_KEY}`,
                'Content-Type': 'application/json',
                'Prefer': 'return=representation'
            },
            body: JSON.stringify({ edital_id: editalId, status: 'em_processamento' })
        });
        const requestData = await res.json();

        // Trigger material generation (no-cors to avoid CORS issues)
        fetch(N8N_GENERATE_WEBHOOK, {
            method: 'POST',
            mode: 'no-cors',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ requestId: requestData[0].id, editalId: editalId })
        }).catch(() => { });

        showToast('✅ Interesse registrado! Acompanhe o status.', 'success');
        btn.innerText = '✅ Solicitado';
    } catch (err) {
        showToast('Erro ao processar interesse.', 'danger');
        btn.disabled = false;
        btn.innerText = '✨ Tenho Interesse';
    }
}

function showToast(msg, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.style.borderLeft = `4px solid ${type === 'success' ? '#4ade80' : '#f87171'}`;
    toast.innerText = msg;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
}
