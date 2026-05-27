// Camada de dados do dashboard integrado.
// Fonte principal: Laravel API -> MySQL. O Firebase fica apenas como fila temporaria para o ESP32.

const API = {
  produtos: '/api/produtos',
  pedidos: '/api/pedidos',
};

let PRODUTOS_CONFIG = {};
let escutaTimer = null;

const CORES = ['#D97706', '#3B82F6', '#10B981', '#EC4899', '#8B5CF6', '#F59E0B', '#14B8A6', '#EF4444'];
const ICONES = ['●', '◆', '■', '▲', '★', '✦', '⬟', '⬢'];

async function fetchJson(url) {
  const response = await fetch(url, {
    headers: {
      Accept: 'application/json',
    },
  });

  if (!response.ok) {
    throw new Error(`Falha ao carregar ${url}: ${response.status}`);
  }

  return response.json();
}

async function carregarProdutos() {
  const produtos = await fetchJson(API.produtos);

  PRODUTOS_CONFIG = {};
  produtos.forEach((produto, index) => {
    const key = produto.slug || produto.slug_produto || String(produto.id);
    const preco = Number(produto.preco ?? produto.valor_produto ?? 0);
    const custo = Number(produto.custo ?? produto.custo_produto ?? preco * 0.45);

    PRODUTOS_CONFIG[key] = {
      label: produto.nome || produto.nome_produto || key,
      preco,
      custo,
      cor: CORES[index % CORES.length],
      icone: ICONES[index % ICONES.length],
      servo: Number(produto.servo ?? produto.servo_num ?? index + 1),
    };
  });
}

async function carregarPedidos() {
  if (Object.keys(PRODUTOS_CONFIG).length === 0) {
    await carregarProdutos();
  }

  const resposta = await fetchJson(`${API.pedidos}?per_page=500`);
  const pedidos = Array.isArray(resposta) ? resposta : (resposta.data || []);

  return normalizarPedidos(pedidos);
}

function escutarPedidos(callback) {
  async function atualizar() {
    try {
      const pedidos = await carregarPedidos();
      callback(pedidos);
    } catch (error) {
      console.error('[Dashboard]', error);
      callback([]);
    }
  }

  atualizar();

  if (escutaTimer) {
    clearInterval(escutaTimer);
  }

  escutaTimer = setInterval(atualizar, 5000);
}

function normalizarPedidos(pedidos) {
  return pedidos.map((pedido) => {
    const produto = pedido.produto || {};
    const key = produto.slug_produto || pedido.produto_slug || String(pedido.id_produto);
    const cfg = PRODUTOS_CONFIG[key] || {
      label: produto.nome_produto || key,
      preco: Number(pedido.preco_unit || produto.valor_produto || 0),
      custo: Number(pedido.custo_unit || produto.custo_produto || 0),
      cor: '#6B7280',
      icone: '●',
      servo: Number(produto.servo_num || pedido.servo || 0),
    };

    const quantidade = Number(pedido.quantidade) || 0;
    const receita = Number(pedido.receita ?? quantidade * cfg.preco);
    const lucro = Number(pedido.lucro ?? receita - quantidade * cfg.custo);
    const createdAt = toTimestamp(pedido.criado_em_pedido || pedido.created_at || pedido.createdAt);
    const status = normalizarStatus(pedido.status);

    return {
      id: pedido.id_pedido || pedido.id || pedido.pedido_id,
      produto: key,
      label: cfg.label,
      preco: cfg.preco,
      custo: cfg.custo,
      cor: cfg.cor,
      icone: cfg.icone,
      servo: cfg.servo,
      quantidade,
      receita,
      lucro,
      margem: receita > 0 ? (lucro / receita * 100) : 0,
      status,
      statusOriginal: pedido.status,
      createdAt,
      data: new Date(createdAt),
    };
  }).sort((a, b) => b.createdAt - a.createdAt);
}

function normalizarStatus(status) {
  if (status === 'concluido' || status === 'finalizado') {
    return 'finalizado';
  }

  if (status === 'erro') {
    return 'erro';
  }

  return 'pendente';
}

function toTimestamp(value) {
  if (!value) {
    return Date.now();
  }

  if (typeof value === 'number') {
    return value < 1000000000000 ? value * 1000 : value;
  }

  const parsed = Date.parse(value);
  return Number.isNaN(parsed) ? Date.now() : parsed;
}

function filtrarPorPeriodo(pedidos, periodo) {
  const agora = Date.now();

  if (periodo === 'total') {
    return pedidos;
  }

  if (periodo === 'hoje') {
    const inicio = new Date();
    inicio.setHours(0, 0, 0, 0);
    return pedidos.filter((pedido) => pedido.createdAt >= inicio.getTime());
  }

  const janelas = {
    semana: 7 * 86400000,
    mes: 30 * 86400000,
  };

  const janela = janelas[periodo] || janelas.mes;
  return pedidos.filter((pedido) => (agora - pedido.createdAt) <= janela);
}

function calcularMetricas(pedidos) {
  const receita = pedidos.reduce((s, p) => s + p.receita, 0);
  const lucro = pedidos.reduce((s, p) => s + p.lucro, 0);
  const unidades = pedidos.reduce((s, p) => s + p.quantidade, 0);
  const margem = receita > 0 ? (lucro / receita * 100) : 0;
  const ticket = pedidos.length > 0 ? (receita / pedidos.length) : 0;

  const chaves = new Set([
    ...Object.keys(PRODUTOS_CONFIG),
    ...pedidos.map((pedido) => pedido.produto),
  ]);

  const porProduto = [...chaves].map((key) => {
    const cfg = PRODUTOS_CONFIG[key] || {
      label: key,
      cor: '#6B7280',
      icone: '●',
    };
    const itens = pedidos.filter((pedido) => pedido.produto === key);

    return {
      key,
      label: cfg.label,
      cor: cfg.cor,
      icone: cfg.icone,
      receita: itens.reduce((s, p) => s + p.receita, 0),
      lucro: itens.reduce((s, p) => s + p.lucro, 0),
      quantidade: itens.reduce((s, p) => s + p.quantidade, 0),
      pedidos: itens.length,
    };
  }).sort((a, b) => b.receita - a.receita);

  return {
    receita,
    lucro,
    unidades,
    margem,
    ticket,
    finalizados: pedidos.filter((pedido) => pedido.status === 'finalizado').length,
    pendentes: pedidos.filter((pedido) => pedido.status === 'pendente').length,
    totalPedidos: pedidos.length,
    porProduto,
  };
}

function calcularSerie(pedidos, periodo) {
  const cfgs = {
    hoje: { slots: 12, ms: 3600000, fmt: (ts) => `${new Date(ts).getHours()}h` },
    semana: { slots: 7, ms: 86400000, fmt: (ts) => ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sab'][new Date(ts).getDay()] },
    mes: { slots: 4, ms: 604800000, fmt: (_, i) => `Sem ${i + 1}` },
    total: {
      slots: 6,
      ms: 2592000000,
      fmt: (_, i) => {
        const data = new Date();
        data.setMonth(data.getMonth() - 5 + i);
        return data.toLocaleString('pt-BR', { month: 'short' });
      },
    },
  };

  const cfg = cfgs[periodo] || cfgs.semana;
  const agora = Date.now();
  const labels = Array.from({ length: cfg.slots }, (_, i) => cfg.fmt(agora - (cfg.slots - 1 - i) * cfg.ms, i));
  const receita = Array(cfg.slots).fill(0);
  const lucro = Array(cfg.slots).fill(0);

  pedidos.forEach((pedido) => {
    const idx = cfg.slots - 1 - Math.floor((agora - pedido.createdAt) / cfg.ms);
    if (idx < 0 || idx >= cfg.slots) {
      return;
    }

    receita[idx] += pedido.receita;
    lucro[idx] += pedido.lucro;
  });

  return { labels, receita, lucro };
}

window.FirebaseData = {
  escutarPedidos,
  filtrarPorPeriodo,
  calcularMetricas,
  calcularSerie,
  get PRODUTOS_CONFIG() {
    return PRODUTOS_CONFIG;
  },
};
