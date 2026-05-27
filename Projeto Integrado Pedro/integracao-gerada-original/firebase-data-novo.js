// ============================================================
// firebase-data.js — VERSÃO ATUALIZADA
// Métricas históricas → API Laravel (MySQL)
// Status ao vivo → Firebase RTDB (fila ativa)
// ============================================================

// ──────────────────────────────────────────────────────────
// CONFIGURAÇÃO — altere conforme o ambiente
// ──────────────────────────────────────────────────────────
const LARAVEL_API = 'http://SEU_IP_OU_DOMINIO/api'; // URL da API Laravel

const FIREBASE_CONFIG = {
  apiKey:            "AIzaSyAHbKS5DUg5pTggQ9G3WQsz59cvRXFm8jY",
  authDomain:        "tcc-teste2-ddf7b.firebaseapp.com",
  databaseURL:       "https://tcc-teste2-ddf7b-default-rtdb.firebaseio.com",
  projectId:         "tcc-teste2-ddf7b",
};

// Produtos e seus metadados visuais (deve bater com os slugs do MySQL)
const PRODUTOS_CONFIG = {
  banana:  { label: 'Banana',  cor: '#D97706', icone: '🍌', servo: 1 },
  abajur:  { label: 'Abajur',  cor: '#3B82F6', icone: '💡', servo: 2 },
  celular: { label: 'Celular', cor: '#10B981', icone: '📱', servo: 3 },
};

// ──────────────────────────────────────────────────────────
let _db = null;

function initFirebase() {
  if (_db) return _db;
  if (!firebase.apps.length) firebase.initializeApp(FIREBASE_CONFIG);
  _db = firebase.database();
  return _db;
}

// ============================================================
// Busca métricas do MySQL via API Laravel
// ============================================================
async function buscarMetricasAPI(periodo = 'mes') {
  const res = await fetch(`${LARAVEL_API}/dashboard?periodo=${periodo}`);
  if (!res.ok) throw new Error(`API erro ${res.status}`);
  return res.json();
}

// ============================================================
// Busca lista de pedidos paginada do MySQL
// ============================================================
async function buscarPedidosAPI(page = 1) {
  const res = await fetch(`${LARAVEL_API}/pedidos?page=${page}`);
  if (!res.ok) throw new Error(`API erro ${res.status}`);
  return res.json();
}

// ============================================================
// Escuta a fila ativa do Firebase em tempo real
// Apenas pedidos ainda não concluídos ficam aqui
// ============================================================
function escutarFilaAtiva(callback) {
  const db = initFirebase();
  db.ref('fila').on('value', snap => {
    const raw  = snap.val() ?? {};
    const fila = Object.entries(raw).map(([key, p]) => ({
      firebaseKey: key, ...p,
      cfg: PRODUTOS_CONFIG[p.produto] ?? { label: p.produto, cor: '#6B7280', icone: '📦' },
    })).sort((a, b) => a.timestamp - b.timestamp);
    callback(fila);
  });
}

// ============================================================
// Exporta para o app.js
// ============================================================
window.FirebaseData = {
  buscarMetricasAPI,
  buscarPedidosAPI,
  escutarFilaAtiva,
  PRODUTOS_CONFIG,
};
