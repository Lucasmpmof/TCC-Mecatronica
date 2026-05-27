// ============================================================
// app.js — Lógica do dashboard executivo TCC
// Lê dados via FirebaseData (firebase-data.js)
// ============================================================

/* ------ Estado Global ------ */
let TODOS_PEDIDOS = [];
let PERIODO       = 'hoje';
let SORT_COL      = 'createdAt';
let SORT_DIR      = -1; // -1 desc, 1 asc

let chartLine  = null;
let chartDonut = null;
let chartBar   = null;
let chartLucro = null;
let chartServo = null;

const BRL = v => v.toLocaleString('pt-BR', { style:'currency', currency:'BRL' });
const PCT = v => v.toFixed(1) + '%';
const STATUS_LABEL = status => status === 'finalizado' ? 'finalizado' : status === 'erro' ? 'erro' : 'pendente';
const STATUS_CLASS = status => status === 'finalizado' ? 's-fin' : status === 'erro' ? 's-err' : 's-pend';

/* ============================================================
   INICIALIZAÇÃO
============================================================ */
document.addEventListener('DOMContentLoaded', () => {
  setupNav();
  setupPeriod();
  setupBurger();

  FirebaseData.escutarPedidos(pedidos => {
    TODOS_PEDIDOS = pedidos;
    document.getElementById('conn-dot').classList.add('ok');
    document.getElementById('conn-txt').textContent = 'conectado';
    renderAll();
  });
});

/* ============================================================
   NAVEGAÇÃO
============================================================ */
function setupNav() {
  document.querySelectorAll('.nav-item').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
      btn.classList.add('active');
      const tab = btn.dataset.tab;
      document.getElementById('tab-' + tab).classList.add('active');

      const titles = {
        visao:    ['Visão Geral',  'Resumo executivo do negócio'],
        vendas:   ['Vendas',       'Histórico e análise de pedidos'],
        produtos: ['Produtos',     'Desempenho individual por produto'],
        servos:   ['Servos',       'Acionamentos dos servo motores'],
      };
      const [title, sub] = titles[tab] ?? ['', ''];
      document.getElementById('page-title').textContent = title;
      document.getElementById('page-sub').textContent   = sub;

      // Mobile: fecha sidebar
      document.getElementById('sidebar').classList.remove('open');

      renderAll();
    });
  });
}

function setupPeriod() {
  document.querySelectorAll('.pbtn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.pbtn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      PERIODO = btn.dataset.p;
      const lbls = { hoje:'hoje (por hora)', semana:'últimos 7 dias', mes:'este mês', total:'histórico geral' };
      const lbl = document.getElementById('chart-period-lbl');
      if (lbl) lbl.textContent = lbls[PERIODO] ?? '';
      renderAll();
    });
  });
}

function setupBurger() {
  document.getElementById('burger').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
  });
}

/* ============================================================
   RENDER PRINCIPAL
============================================================ */
function renderAll() {
  const pedidos  = FirebaseData.filtrarPorPeriodo(TODOS_PEDIDOS, PERIODO);
  const metricas = FirebaseData.calcularMetricas(pedidos);
  const serie    = FirebaseData.calcularSerie(pedidos, PERIODO);

  renderInsight(pedidos, metricas);
  renderKpis(metricas);
  renderLineChart(serie);
  renderDonut(metricas);
  renderRanking(metricas);
  renderQueue();
  renderVendasTable();
  renderBarChart(metricas);
  renderProdCards(metricas);
  renderLucroChart(metricas);
  renderServos(pedidos, metricas, serie);
}

/* ============================================================
   INSIGHT AUTOMÁTICO
============================================================ */
function renderInsight(pedidos, m) {
  const el = document.getElementById('insight-txt');
  if (!el) return;

  if (pedidos.length === 0) {
    el.textContent = 'Nenhum pedido registrado no período selecionado. Aguardando dados…';
    return;
  }

  const top = m.porProduto[0];
  const fin = m.finalizados;
  const tx  = m.totalPedidos > 0 ? Math.round(fin / m.totalPedidos * 100) : 0;
  const insights = [
    `${m.totalPedidos} pedido${m.totalPedidos>1?'s':''} recebido${m.totalPedidos>1?'s':''} no período — receita total de ${BRL(m.receita)}.`,
    `O produto mais vendido é ${top?.label ?? '—'} (${BRL(top?.receita ?? 0)} em receita).`,
    `${tx}% dos pedidos já foram finalizados. Margem média de lucro: ${PCT(m.margem)}.`,
    `Lucro líquido acumulado no período: ${BRL(m.lucro)}.`,
  ];
  el.textContent = insights[Math.floor(Date.now() / 8000) % insights.length];
}

/* ============================================================
   KPIs
============================================================ */
function renderKpis(m) {
  const el = document.getElementById('kpi-grid');
  if (!el) return;

  const cards = [
    { icon:'💰', label:'Receita Total',    val: BRL(m.receita),     trend:'neu', trendTxt:'no período',       color:'#F59E0B' },
    { icon:'📈', label:'Lucro Líquido',    val: BRL(m.lucro),       trend: m.lucro>0?'up':'down', trendTxt: m.lucro>0?'positivo':'atenção', color:'#10B981' },
    { icon:'🛒', label:'Pedidos',          val: m.totalPedidos,     trend:'neu', trendTxt:`${m.finalizados} finalizados`,  color:'#3B82F6' },
    { icon:'🎯', label:'Ticket Médio',     val: BRL(m.ticket),      trend:'neu', trendTxt:'por pedido',        color:'#8B5CF6' },
    { icon:'📦', label:'Unidades',         val: m.unidades,         trend:'neu', trendTxt:'expedidas',         color:'#EC4899' },
    { icon:'💹', label:'Margem de Lucro',  val: PCT(m.margem),      trend: m.margem>=30?'up':m.margem>=15?'neu':'down', trendTxt: m.margem>=30?'ótima':m.margem>=15?'regular':'baixa', color:'#F59E0B' },
  ];

  el.innerHTML = cards.map((c, i) => `
    <div class="kpi-card" style="--kpi-color:${c.color};animation-delay:${i*60}ms">
      <div class="kpi-icon">${c.icon}</div>
      <div class="kpi-label">${c.label}</div>
      <div class="kpi-value" style="color:${c.color}">${c.val}</div>
      <div class="kpi-trend ${c.trend}">
        ${c.trend==='up'?'▲':c.trend==='down'?'▼':'–'} ${c.trendTxt}
      </div>
    </div>
  `).join('');
}

/* ============================================================
   GRÁFICO DE LINHA (Receita × Lucro)
============================================================ */
function renderLineChart(serie) {
  const ctx = document.getElementById('lineChart');
  if (!ctx) return;

  const legEl = document.getElementById('legend-line');
  if (legEl) legEl.innerHTML = `
    <div class="leg-item"><div class="leg-sq" style="background:#F59E0B"></div>Receita</div>
    <div class="leg-item"><div class="leg-sq" style="background:#10B981"></div>Lucro</div>
  `;

  if (chartLine) chartLine.destroy();
  chartLine = new Chart(ctx, {
    type: 'line',
    data: {
      labels: serie.labels,
      datasets: [
        {
          label: 'Receita', data: serie.receita,
          borderColor: '#F59E0B', backgroundColor: 'rgba(245,158,11,.08)',
          borderWidth: 2.5, pointRadius: 4, pointBackgroundColor: '#F59E0B',
          tension: .4, fill: true,
        },
        {
          label: 'Lucro', data: serie.lucro,
          borderColor: '#10B981', backgroundColor: 'rgba(16,185,129,.06)',
          borderWidth: 2, pointRadius: 3, pointBackgroundColor: '#10B981',
          tension: .4, fill: true, borderDash: [6,3],
        },
      ]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend:{ display:false }, tooltip:{ callbacks:{ label: ctx => BRL(ctx.raw) } } },
      scales: {
        x: { grid:{ color:'rgba(255,255,255,.04)' }, ticks:{ color:'#5A6070', font:{size:11,family:'JetBrains Mono'} } },
        y: { grid:{ color:'rgba(255,255,255,.04)' }, ticks:{ color:'#5A6070', font:{size:11,family:'JetBrains Mono'}, callback: v => 'R$'+v }, beginAtZero:true },
      }
    }
  });
}

/* ============================================================
   DONUT
============================================================ */
function renderDonut(m) {
  const ctx = document.getElementById('doughnut');
  if (!ctx) return;

  const prods  = m.porProduto;
  const vals   = prods.map(p => p.receita);
  const total  = vals.reduce((a,b)=>a+b, 0);
  const colors = prods.map(p => p.cor);

  if (chartDonut) chartDonut.destroy();
  chartDonut = new Chart(ctx, {
    type: 'doughnut',
    data: { labels: prods.map(p=>p.label), datasets:[{ data:vals, backgroundColor:colors, borderWidth:0, hoverOffset:6 }] },
    options: {
      responsive:true, maintainAspectRatio:false, cutout:'70%',
      plugins:{ legend:{display:false}, tooltip:{ callbacks:{ label: c => BRL(c.raw) } } }
    }
  });

  const legEl = document.getElementById('donut-legend');
  if (legEl) legEl.innerHTML = prods.map(p => {
    const pct = total > 0 ? Math.round(p.receita/total*100) : 0;
    return `<div class="donut-leg-item">
      <div class="donut-leg-left">
        <div class="donut-leg-dot" style="background:${p.cor}"></div>
        <span style="text-transform:capitalize">${p.label}</span>
      </div>
      <span class="donut-leg-pct">${pct}%</span>
    </div>`;
  }).join('');
}

/* ============================================================
   RANKING DE PRODUTOS
============================================================ */
function renderRanking(m) {
  const el = document.getElementById('prod-ranking');
  if (!el) return;

  const prods  = m.porProduto;
  const maxRec = Math.max(...prods.map(p=>p.receita), 1);

  if (prods.every(p => p.receita === 0)) {
    el.innerHTML = `<div class="empty-state"><span class="empty-state-icon">📊</span>Nenhuma venda no período.</div>`;
    return;
  }

  el.innerHTML = prods.map((p, i) => {
    const pct = Math.round(p.receita / maxRec * 100);
    return `<div class="rank-item">
      <span class="rank-num">${i+1}</span>
      <span class="rank-icon">${p.icone}</span>
      <div class="rank-info">
        <div class="rank-name">${p.label}</div>
        <div class="rank-val">${p.quantidade} un · ${p.pedidos} pedido${p.pedidos!==1?'s':''}</div>
      </div>
      <div class="rank-bar-wrap">
        <div class="rank-track"><div class="rank-fill" style="width:${pct}%;background:${p.cor}"></div></div>
      </div>
      <div class="rank-money" style="color:${p.cor}">${BRL(p.receita)}</div>
    </div>`;
  }).join('');
}

/* ============================================================
   FILA DE PEDIDOS RECENTES
============================================================ */
function renderQueue() {
  const el = document.getElementById('queue-list');
  if (!el) return;

  const cfg = FirebaseData.PRODUTOS_CONFIG;
  const items = TODOS_PEDIDOS.slice(0, 7);

  const countEl = document.getElementById('pending-count');
  const pend = TODOS_PEDIDOS.filter(p => p.status === 'pendente').length;
  if (countEl) countEl.textContent = pend > 0 ? `${pend} pendente${pend>1?'s':''}` : '';

  if (items.length === 0) {
    el.innerHTML = `<div class="empty-state"><span class="empty-state-icon">📭</span>Nenhum pedido ainda.</div>`;
    return;
  }

  const agora = Date.now();
  el.innerHTML = items.map(p => {
    const mins = Math.round((agora - p.createdAt) / 60000);
    const timeStr = mins < 1 ? 'agora' : mins < 60 ? `${mins}min atrás` : `${Math.floor(mins/60)}h atrás`;
    return `<div class="queue-item">
      <span class="q-num">#${p.id}</span>
      <span class="q-icon">${p.icone}</span>
      <div class="q-info">
        <div class="q-prod">${p.label}</div>
        <div class="q-qty">${p.quantidade} unidade${p.quantidade!==1?'s':''}</div>
      </div>
      <span class="status-pill ${STATUS_CLASS(p.status)}">${STATUS_LABEL(p.status)}</span>
      <span class="q-time">${timeStr}</span>
    </div>`;
  }).join('');
}

/* ============================================================
   TABELA DE VENDAS
============================================================ */
function sortTable(col) {
  if (SORT_COL === col) SORT_DIR *= -1;
  else { SORT_COL = col; SORT_DIR = -1; }
  renderVendasTable();
}

function renderVendasTable() {
  const tbody   = document.getElementById('vendas-tbody');
  const footEl  = document.getElementById('table-footer');
  if (!tbody) return;

  const search    = (document.getElementById('search-vendas')?.value ?? '').toLowerCase();
  const statusFil = document.getElementById('filter-status')?.value ?? '';
  const pedidos   = FirebaseData.filtrarPorPeriodo(TODOS_PEDIDOS, PERIODO);

  let filtrados = pedidos.filter(p => {
    const matchSearch = !search || p.label.toLowerCase().includes(search) || p.id.toString().includes(search);
    const matchStatus = !statusFil || p.status === statusFil;
    return matchSearch && matchStatus;
  });

  filtrados.sort((a, b) => {
    const va = a[SORT_COL] ?? ''; const vb = b[SORT_COL] ?? '';
    return (va < vb ? -1 : va > vb ? 1 : 0) * SORT_DIR;
  });

  if (filtrados.length === 0) {
    tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text3)">Nenhum resultado encontrado.</td></tr>`;
  } else {
    tbody.innerHTML = filtrados.map(p => {
      const dt    = p.data.toLocaleString('pt-BR', {day:'2-digit',month:'2-digit',year:'2-digit',hour:'2-digit',minute:'2-digit'});
      return `<tr>
        <td class="td-mono" style="color:var(--text3)">#${p.id}</td>
        <td class="td-cap">${p.icone} ${p.label}</td>
        <td class="td-mono">${p.quantidade}</td>
        <td class="td-mono td-pos">${BRL(p.receita)}</td>
        <td class="td-mono td-pos">${BRL(p.lucro)}</td>
        <td class="td-mono ${p.margem >= 30?'td-pos':p.margem>=15?'td-warn':''}">${PCT(p.margem)}</td>
        <td><span class="status-pill ${STATUS_CLASS(p.status)}">${STATUS_LABEL(p.status)}</span></td>
        <td class="td-mono" style="color:var(--text3);font-size:11px">${dt}</td>
      </tr>`;
    }).join('');
  }

  if (footEl) {
    const recTotal = filtrados.reduce((s,p)=>s+p.receita,0);
    footEl.innerHTML = `<span>${filtrados.length} pedido${filtrados.length!==1?'s':''}</span><span>Receita filtrada: <strong style="color:var(--accent)">${BRL(recTotal)}</strong></span>`;
  }
}

/* ============================================================
   GRÁFICO DE BARRAS (aba Vendas)
============================================================ */
function renderBarChart(m) {
  const ctx = document.getElementById('barChart');
  if (!ctx) return;
  if (chartBar) chartBar.destroy();
  chartBar = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: m.porProduto.map(p => p.label),
      datasets: [
        { label:'Receita', data: m.porProduto.map(p=>p.receita), backgroundColor: m.porProduto.map(p=>p.cor+'99'), borderColor: m.porProduto.map(p=>p.cor), borderWidth:1.5, borderRadius:6 },
        { label:'Lucro',   data: m.porProduto.map(p=>p.lucro),   backgroundColor: m.porProduto.map(p=>p.cor+'44'), borderColor: m.porProduto.map(p=>p.cor), borderWidth:1.5, borderRadius:6, borderDash:[4,4] },
      ]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{ labels:{ color:'#9DA3AE', font:{family:'Sora'} } }, tooltip:{ callbacks:{ label: c => c.dataset.label+': '+BRL(c.raw) } } },
      scales: {
        x:{ grid:{display:false}, ticks:{ color:'#5A6070', font:{family:'Sora'} } },
        y:{ grid:{ color:'rgba(255,255,255,.04)' }, ticks:{ color:'#5A6070', callback: v=>'R$'+v, font:{family:'JetBrains Mono',size:10} }, beginAtZero:true },
      }
    }
  });
}

/* ============================================================
   PRODUTO CARDS
============================================================ */
function renderProdCards(m) {
  const el = document.getElementById('prod-cards');
  if (!el) return;
  const cfg = FirebaseData.PRODUTOS_CONFIG;
  el.innerHTML = m.porProduto.map(p => {
    const prodCfg = cfg[p.key] ?? {};
    const margem  = p.receita > 0 ? (p.lucro / p.receita * 100) : 0;
    return `<div class="prod-card">
      <div class="prod-card-top">
        <div class="prod-card-icon" style="background:${p.cor}18;color:${p.cor}">${p.icone}</div>
        <div>
          <div class="prod-card-name">${p.label}</div>
          <div class="prod-card-servo">Servo ${prodCfg.servo ?? '?'} · R$ ${prodCfg.preco?.toFixed(2) ?? '—'} / un</div>
        </div>
      </div>
      <div class="prod-stat-grid">
        <div class="prod-stat">
          <div class="prod-stat-label">Receita</div>
          <div class="prod-stat-val" style="color:${p.cor}">${BRL(p.receita)}</div>
        </div>
        <div class="prod-stat">
          <div class="prod-stat-label">Lucro</div>
          <div class="prod-stat-val" style="color:var(--green)">${BRL(p.lucro)}</div>
        </div>
        <div class="prod-stat">
          <div class="prod-stat-label">Unidades</div>
          <div class="prod-stat-val">${p.quantidade}</div>
        </div>
        <div class="prod-stat">
          <div class="prod-stat-label">Pedidos</div>
          <div class="prod-stat-val">${p.pedidos}</div>
        </div>
      </div>
      <div class="prod-margin-bar">
        <div class="prod-margin-fill" style="width:${Math.min(margem,100).toFixed(1)}%;background:${p.cor}"></div>
      </div>
      <div style="font-size:11px;color:var(--text3);margin-top:5px">Margem: <strong style="color:${p.cor}">${PCT(margem)}</strong></div>
    </div>`;
  }).join('');
}

/* ============================================================
   LUCRO CHART (aba Produtos)
============================================================ */
function renderLucroChart(m) {
  const ctx = document.getElementById('lucroChart');
  if (!ctx) return;
  if (chartLucro) chartLucro.destroy();
  chartLucro = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: m.porProduto.map(p => p.label),
      datasets: [
        { label:'Receita', data: m.porProduto.map(p=>p.receita), backgroundColor:'#F59E0B44', borderColor:'#F59E0B', borderWidth:2, borderRadius:8 },
        { label:'Custo',   data: m.porProduto.map(p=>p.receita-p.lucro), backgroundColor:'#EF444444', borderColor:'#EF4444', borderWidth:2, borderRadius:8 },
        { label:'Lucro',   data: m.porProduto.map(p=>p.lucro),   backgroundColor:'#10B98144', borderColor:'#10B981', borderWidth:2, borderRadius:8 },
      ]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{ labels:{ color:'#9DA3AE', font:{family:'Sora'} } }, tooltip:{ callbacks:{ label: c => c.dataset.label+': '+BRL(c.raw) } } },
      scales: {
        x:{ grid:{display:false}, ticks:{ color:'#5A6070' } },
        y:{ grid:{ color:'rgba(255,255,255,.04)' }, ticks:{ color:'#5A6070', callback: v=>'R$'+v }, beginAtZero:true },
      }
    }
  });
}

/* ============================================================
   SERVOS
============================================================ */
function renderServos(pedidos, m, serie) {
  const cfg = FirebaseData.PRODUTOS_CONFIG;
  const gridEl = document.getElementById('servo-big-grid');
  if (!gridEl) return;

  const maxAc = Math.max(...m.porProduto.map(p=>p.quantidade), 1);

  gridEl.innerHTML = m.porProduto.map(p => {
    const prodCfg = cfg[p.key] ?? {};
    const pct     = Math.round(p.quantidade / maxAc * 100);
    return `<div class="servo-big-card" style="border-color:${p.cor}33">
      <span class="servo-gear" style="color:${p.cor};filter:drop-shadow(0 0 8px ${p.cor}66)">⚙</span>
      <div class="servo-big-name">Servo ${prodCfg.servo ?? '?'} — ${p.label}</div>
      <div class="servo-big-count" style="color:${p.cor}">${p.quantidade}</div>
      <div class="servo-big-label">acionamentos no período</div>
      <div class="servo-big-bar">
        <div class="servo-big-fill" style="width:${pct}%;background:${p.cor}"></div>
      </div>
      <div style="font-size:11px;color:var(--text3);margin-top:8px">${pct}% da capacidade relativa</div>
    </div>`;
  }).join('');

  // gráfico servo
  const ctxS = document.getElementById('servoChart');
  if (!ctxS) return;
  if (chartServo) chartServo.destroy();

  // série por produto (quantidade de unidades por slot de tempo)
  const seriePorProd = m.porProduto.map(prod => {
    const itensProd = pedidos.filter(p => p.produto === prod.key);
    const cfgSerie  = {
      hoje:   { slots:12, ms:3600000 }, semana:{ slots:7,  ms:86400000 },
      mes:    { slots:4,  ms:604800000 }, total:{ slots:6,  ms:2592000000 },
    }[PERIODO] ?? { slots:7, ms:86400000 };
    const agora = Date.now();
    const data  = Array(cfgSerie.slots).fill(0);
    itensProd.forEach(p => {
      const idx = cfgSerie.slots - 1 - Math.floor((agora - p.createdAt)/cfgSerie.ms);
      if (idx >= 0 && idx < cfgSerie.slots) data[idx] += p.quantidade;
    });
    return { label: prod.label, data, borderColor: prod.cor, backgroundColor: prod.cor+'22', borderWidth:2, tension:.35, fill:true, pointRadius:3, pointBackgroundColor: prod.cor };
  });

  chartServo = new Chart(ctxS, {
    type: 'line',
    data: { labels: serie.labels, datasets: seriePorProd },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{ labels:{ color:'#9DA3AE', font:{family:'Sora'} } } },
      scales: {
        x:{ grid:{ color:'rgba(255,255,255,.04)' }, ticks:{ color:'#5A6070' } },
        y:{ grid:{ color:'rgba(255,255,255,.04)' }, ticks:{ color:'#5A6070', stepSize:1 }, beginAtZero:true },
      }
    }
  });
}
