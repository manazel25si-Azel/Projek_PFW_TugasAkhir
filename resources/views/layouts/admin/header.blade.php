<!-- Header Start -->
<header class="app-header">
  <nav class="navbar navbar-expand-lg navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item d-block d-xl-none">
        <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
          <i class="ti ti-menu-2"></i>
        </a>
      </li>
    </ul>
    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
      <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
        <li class="nav-item dropdown">
          <a class="nav-link d-flex align-items-center gap-2" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
            aria-expanded="false">
            <img src="{{ Auth::user()->profile_picture_url }}" alt="Foto profil" width="45" height="45" class="rounded-circle" style="object-fit:cover;">
            <span class="d-none d-md-block text-start lh-sm">
              <span class="d-block fw-semibold text-dark">{{ Auth::user()->name }}</span>
              <span class="badge bg-primary">{{ Auth::user()->role }}</span>
            </span>
          </a>
          <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
            <div class="message-body">
              <div class="px-3 py-2">
                <p class="mb-0 fw-semibold">{{ Auth::user()->name }}</p>
                <p class="mb-1 fs-2 text-muted">{{ Auth::user()->email }}</p>
                <span class="badge bg-primary">Role: {{ Auth::user()->role }}</span>
                @if (session('last_login'))
                  <p class="mb-0 mt-2 fs-2 text-muted">Login terakhir: {{ session('last_login') }}</p>
                @endif
              </div>
              <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 dropdown-item">
                <i class="ti ti-user fs-6"></i>
                <p class="mb-0 fs-3">Profil Saya</p>
              </a>
              <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 dropdown-item">
                <i class="ti ti-world fs-6"></i>
                <p class="mb-0 fs-3">Lihat Website</p>
              </a>
              <form method="POST" action="{{ route('logout') }}" class="mx-3 mt-2 d-grid">
                @csrf
                <button type="submit" class="btn btn-outline-primary">Logout</button>
              </form>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </nav>
</header>
<!-- Header End -->
