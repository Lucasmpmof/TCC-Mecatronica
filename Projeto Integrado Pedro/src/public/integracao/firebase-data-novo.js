// Dashboard auxiliar para a nova arquitetura.
// Historico: Laravel/MySQL via API.
// Fila viva: Firebase RTDB.

const LARAVEL_API = '/api';

const FIREBASE_CONFIG = {
  apiKey: 'AIzaSyAHbKS5DUg5pTggQ9G3WQsz59cvRXFm8jY',
  authDomain: 'tcc-teste2-ddf7b.firebaseapp.com',
  databaseURL: 'https://tcc-teste2-ddf7b-default-rtdb.firebaseio.com',
  projectId: 'tcc-teste2-ddf7b',
};

let _db = null;

function initFirebase() {
  if (_db) return _db;
  if (!firebase.apps.length) firebase.initializeApp(FIREBASE_CONFIG);
  _db = firebase.database();
  return _db;
}

async function buscarProdutosAPI() {
  const res = await fetch(`${LARAVEL_API}/produtos`);
  if (!res.ok) throw new Error(`API erro ${res.status}`);
  return res.json();
}

async function buscarMetricasAPI(periodo = 'mes') {
  const res = await fetch(`${LARAVEL_API}/dashboard?periodo=${periodo}`);
  if (!res.ok) throw new Error(`API erro ${res.status}`);
  return res.json();
}

async function buscarPedidosAPI(page = 1) {
  const res = await fetch(`${LARAVEL_API}/pedidos?page=${page}`);
  if (!res.ok) throw new Error(`API erro ${res.status}`);
  return res.json();
}

function escutarFilaAtiva(callback) {
  const db = initFirebase();
  db.ref('fila').on('value', (snap) => {
    const raw = snap.val() ?? {};
    const fila = Object.entries(raw)
      .map(([firebaseKey, pedido]) => ({ firebaseKey, ...pedido }))
      .sort((a, b) => a.timestamp - b.timestamp);

    callback(fila);
  });
}

window.FirebaseData = {
  buscarProdutosAPI,
  buscarMetricasAPI,
  buscarPedidosAPI,
  escutarFilaAtiva,
};
