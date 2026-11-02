<li class="nav-small-cap">
  <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
  <span class="hide-menu">Master Data</span>
</li>
<li class="sidebar-item">
  <a class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}" aria-expanded="false">
    <span>
      <i class="ti ti-category"></i>
    </span>
    <span class="hide-menu">Kategori</span>
  </a>
</li>
<li class="sidebar-item">
  <a class="sidebar-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}" aria-expanded="false">
    <span>
      <i class="ti ti-users"></i>
    </span>
    <span class="hide-menu">Pelanggan</span>
  </a>
</li>
<li class="sidebar-item">
  <a class="sidebar-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}" aria-expanded="false">
    <span>
      <i class="ti ti-package"></i>
    </span>
    <span class="hide-menu">Produk</span>
  </a>
</li>
<li class="sidebar-item">
  <a class="sidebar-link {{ request()->routeIs('ulasan.*') ? 'active' : '' }}" href="{{ route('ulasan.index') }}" aria-expanded="false">
    <span>
      <i class="ti ti-star"></i>
    </span>
    <span class="hide-menu">Ulasan</span>
  </a>
</li>
<li class="sidebar-item">
  <a class="sidebar-link {{ request()->routeIs('promo.*') ? 'active' : '' }}" href="{{ route('promo.index') }}" aria-expanded="false">
    <span>
      <i class="ti ti-discount-2"></i>
    </span>
    <span class="hide-menu">Promo</span>
  </a>
</li>
