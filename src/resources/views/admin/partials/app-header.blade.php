<!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="{{ route('home') }}" class="nav-link">Home</a>
            </li>
          </ul>
          <!--end::Start Navbar Links-->

          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">

            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::User Menu Dropdown-->
            @php
            $usuarioLogado = auth('admin')->user();
            $fotoUsuario = $usuarioLogado && $usuarioLogado->foto_usuario ? asset('dash/asset/img/user/' . $usuarioLogado->foto_usuario) : asset('dash/assets/img/user/user.png');
            @endphp

            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="{{ $fotoUsuario }}"
                  class="user-image rounded-circle shadow"
                  alt="{{ $usuarioLogado->nome_usuario }}"
                />
                <span class="d-none d-md-inline">{{ $usuarioLogado->nome_usuario }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!--begin::User Image-->
                <li class="user-header text-bg-primary">
                  <img
                    src="{{ $fotoUsuario }}"
                    class="rounded-circle shadow"
                    alt="{{ $usuarioLogado->nome_usuario }}"
                  />
                  <p>
                    {{ $usuarioLogado->nome_usuario }}
                    <small>{{$usuarioLogado->email_usuario}} | {{ $usuarioLogado->perfil_usuario }}</small>
                    <br>
                    <small>Funcionário desde: {{date('d/m/Y', strtotime($usuarioLogado->criado_em_usuario))}} </small>
                  </p>
                </li>
                <!--end::User Image-->

                <!--begin::Menu Footer-->
                <li class="user-footer">
                  <a href="#" class="btn btn-outline-secondary">Perfil</a>
                  <form action="{{ route('admin.logout') }}" method="POST" class="float-end">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger float-end">Sair</button>
                  </form>
                </li>
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>