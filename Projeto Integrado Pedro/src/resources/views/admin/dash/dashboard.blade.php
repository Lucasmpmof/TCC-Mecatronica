<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>Painel Executivo - TCC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('tcc-dashboard/style.css') }}" />
  </head>
  <body>
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-logo">
        <div class="logo-mark">T</div>
        <span class="logo-text">TCC<em>Panel</em></span>
      </div>

      <nav class="sidebar-nav">
        <button class="nav-item active" data-tab="visao">
          <span class="nav-icon">01</span>
          <span class="nav-label">Visao Geral</span>
        </button>
        <button class="nav-item" data-tab="vendas">
          <span class="nav-icon">02</span>
          <span class="nav-label">Vendas</span>
        </button>
        <button class="nav-item" data-tab="produtos">
          <span class="nav-icon">03</span>
          <span class="nav-label">Produtos</span>
        </button>
        <button class="nav-item" data-tab="servos">
          <span class="nav-icon">04</span>
          <span class="nav-label">Servos</span>
        </button>
      </nav>

      <div class="sidebar-footer">
        <a class="conn-pill" href="{{ route('home') }}">
          <span class="conn-dot ok"></span>
          <span>voltar ao site</span>
        </a>
        <div class="conn-pill" id="conn-pill">
          <span class="conn-dot" id="conn-dot"></span>
          <span id="conn-txt">conectando...</span>
        </div>
      </div>
    </aside>

    <div class="layout">
      <header class="topbar">
        <div class="topbar-left">
          <button class="burger" id="burger" aria-label="Menu">☰</button>
          <div>
            <h1 class="page-title" id="page-title">Visao Geral</h1>
            <p class="page-sub" id="page-sub">Resumo executivo do negocio</p>
          </div>
        </div>
        <div class="topbar-right">
          <div class="period-group">
            <button class="pbtn active" data-p="hoje">Hoje</button>
            <button class="pbtn" data-p="semana">Semana</button>
            <button class="pbtn" data-p="mes">Mes</button>
            <button class="pbtn" data-p="total">Total</button>
          </div>
          <div class="live-badge">
            <span class="live-pulse"></span>
            Ao vivo
          </div>
        </div>
      </header>

      <main class="content">
        <section class="tab-panel active" id="tab-visao">
          <div class="insight-bar" id="insight-bar">
            <span class="insight-icon">*</span>
            <span id="insight-txt">Analisando dados...</span>
          </div>

          <div class="kpi-grid" id="kpi-grid"></div>

          <div class="charts-row">
            <div class="card chart-card">
              <div class="card-head">
                <div>
                  <div class="card-title">Receita x Lucro</div>
                  <div class="card-sub" id="chart-period-lbl">evolucao no periodo</div>
                </div>
                <div class="legend-inline" id="legend-line"></div>
              </div>
              <div class="chart-wrap" style="height: 240px">
                <canvas id="lineChart"></canvas>
              </div>
            </div>
            <div class="card chart-card chart-card--sm">
              <div class="card-head">
                <div class="card-title">Distribuicao</div>
              </div>
              <div class="chart-wrap" style="height: 180px">
                <canvas id="doughnut"></canvas>
              </div>
              <div id="donut-legend" class="donut-legend"></div>
            </div>
          </div>

          <div class="bottom-row">
            <div class="card">
              <div class="card-head">
                <div class="card-title">Ranking de Produtos</div>
              </div>
              <div id="prod-ranking"></div>
            </div>
            <div class="card">
              <div class="card-head">
                <div class="card-title">Pedidos Recentes</div>
                <span class="card-badge" id="pending-count"></span>
              </div>
              <div id="queue-list"></div>
            </div>
          </div>
        </section>

        <section class="tab-panel" id="tab-vendas">
          <div class="card" style="margin-bottom: 16px">
            <div class="card-head">
              <div class="card-title">Historico de Vendas</div>
              <div style="display: flex; gap: 8px; align-items: center">
                <input
                  class="search-input"
                  id="search-vendas"
                  placeholder="Buscar produto..."
                  oninput="renderVendasTable()"
                />
                <select
                  class="search-input"
                  id="filter-status"
                  onchange="renderVendasTable()"
                  style="width: auto; cursor: pointer"
                >
                  <option value="">Todos os status</option>
                  <option value="pendente">Pendente</option>
                  <option value="finalizado">Finalizado</option>
                  <option value="erro">Erro</option>
                </select>
              </div>
            </div>
            <div class="table-wrap">
              <table class="data-table" id="vendas-table">
                <thead>
                  <tr>
                    <th onclick="sortTable('id')">ID</th>
                    <th onclick="sortTable('label')">Produto</th>
                    <th onclick="sortTable('quantidade')">Qtd</th>
                    <th onclick="sortTable('receita')">Receita</th>
                    <th onclick="sortTable('lucro')">Lucro</th>
                    <th onclick="sortTable('margem')">Margem</th>
                    <th onclick="sortTable('status')">Status</th>
                    <th onclick="sortTable('createdAt')">Data/Hora</th>
                  </tr>
                </thead>
                <tbody id="vendas-tbody"></tbody>
              </table>
            </div>
            <div class="table-footer" id="table-footer"></div>
          </div>

          <div class="card">
            <div class="card-head">
              <div class="card-title">Receita por Produto no Periodo</div>
            </div>
            <div class="chart-wrap" style="height: 220px">
              <canvas id="barChart"></canvas>
            </div>
          </div>
        </section>

        <section class="tab-panel" id="tab-produtos">
          <div class="prod-cards-grid" id="prod-cards"></div>
          <div class="card" style="margin-top: 16px">
            <div class="card-head">
              <div class="card-title">Lucro x Receita por Produto</div>
            </div>
            <div class="chart-wrap" style="height: 220px">
              <canvas id="lucroChart"></canvas>
            </div>
          </div>
        </section>

        <section class="tab-panel" id="tab-servos">
          <div class="insight-bar">
            <span class="insight-icon">*</span>
            <span>Cada servo motor e acionado uma vez por unidade do produto correspondente.</span>
          </div>
          <div class="servo-big-grid" id="servo-big-grid"></div>
          <div class="card" style="margin-top: 16px">
            <div class="card-head">
              <div class="card-title">Historico de Acionamentos</div>
            </div>
            <div class="chart-wrap" style="height: 220px">
              <canvas id="servoChart"></canvas>
            </div>
          </div>
        </section>
      </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
    <script src="{{ asset('tcc-dashboard/dashboard-data.js') }}"></script>
    <script src="{{ asset('tcc-dashboard/app.js') }}"></script>
  </body>
</html>
