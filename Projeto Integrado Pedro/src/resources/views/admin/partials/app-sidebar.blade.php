<!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <!-- Logo|Marca -->

          <a href="{{ route('admin.dash') }}" class="brand-link">


            <!-- Usar caso queira depois
          <img src="{{ asset('dash/assets/img/AdminLTELogo.png') }}" alt="DaVilla Logo" class="brand-image opacity-75 shadow">
           -->
            <span class="brand-text fw-light">DaVilla Admin</span>

          </a>
          <!--end::Brand Link-->
        </div>
       
        <!-- Menu Lateral -->
        <div class="sidebar-wrapper">
          <nav class="mt-2">

            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Menu Principal"
              data-accordion="false"
              id="navigation"
            >
              <li class="nav-item menu-open">
                <a href="#" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Dashboard
                  </p>
                </a>
              </li>

              <!-- GESTÃO DE CATÁLOGOS -->
              <li class="nav-header">GESTÃO DE CATÁLOGOS</li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-shop"></i>
                  <p>
                    Catálogos
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ route('admin.categoria.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Categorias</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('admin.produto.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Produtos</p>
                    </a>
                  </li>
                </ul>
              </li>

              <!-- GESTÃO COMERCIAL -->
              <li class="nav-header">GESTÃO COMERCIAL</li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-cash-coin"></i>
                  <p>
                    Comercial
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./layout/unfixed-sidebar.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Clientes</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./layout/fixed-sidebar.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Pedidos</p>
                    </a>
                  </li>
                </ul>
              </li>

              <!-- GESTÃO DE ESTOQUE -->
              <li class="nav-header">GESTÃO DE ESTOQUE</li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-seam"></i>
                  <p>
                    Estoque
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./UI/general.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Máterias-primas</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./UI/icons.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Movimentação de estoque</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./UI/timeline.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Fornecedores</p>
                    </a>
                  </li>
                </ul>
              </li>

              <!-- SITE -->
              <li class="nav-header">SITE</li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-window"></i>
                  <p>
                    Conteúdo do site
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./forms/general.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Banners</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./forms/general.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Mensagens de contato</p>
                    </a>
                  </li>
                </ul>
              </li>

              <!-- SISTEMA -->
              <li class="nav-header">SISTEMA</li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-gear"></i>
                  <p>
                    Sistema
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./tables/simple.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Usuários</p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->