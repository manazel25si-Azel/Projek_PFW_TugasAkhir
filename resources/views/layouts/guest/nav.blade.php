@php
  // Di halaman Home cukup "#id" (smooth scroll), di halaman lain arahkan balik ke Home.
  $isHome = request()->routeIs('home');
  $anchor = fn ($id) => $isHome ? '#' . $id : route('home') . '#' . $id;
@endphp
<!-- Nav Start -->
<div id="nav">
  <div class="container-fluid">
    <div id="logo" class="pull-left">
      <a href="{{ route('home') }}">
        <img src="{{ asset('GuestAssets/img/Lyamir.png') }}" width="100px" alt="Lyamir" style="margin-top: 6px;" /></a>
    </div>

    <nav id="nav-menu-container">
      <ul class="nav-menu">
        <li class="{{ $isHome ? 'menu-active' : '' }}"><a href="{{ $isHome ? '#header' : route('home') }}">Home</a></li>
        <li><a href="{{ $anchor('feature') }}">Features</a></li>
        <li><a href="{{ $anchor('process') }}">How Works</a></li>
        <li><a href="{{ $anchor('products') }}">Products</a></li>
        <li><a href="{{ $anchor('promo') }}">Promo</a></li>
        <li><a href="{{ $anchor('testimonials') }}">Reviews</a></li>
        <li><a href="{{ $anchor('faqs') }}">FAQs</a></li>
        @guest
          <li class="{{ request()->routeIs('login') ? 'menu-active' : '' }}"><a href="{{ route('login') }}">Login</a></li>
          <li class="{{ request()->routeIs('register') ? 'menu-active' : '' }}"><a href="{{ route('register') }}">Register</a></li>
        @endguest
        @auth
          @if (Auth::user()->isAdmin())
            <li><a href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
          @endif
          <li>
            <a href="{{ route('profile.edit') }}" title="Profil Saya" style="display:inline;">
              <img src="{{ Auth::user()->profile_picture_url }}" alt="Foto profil" width="30" height="30"
                style="border-radius:50%; object-fit:cover; vertical-align:middle;">
              {{ Auth::user()->name }}
            </a>
            <span style="color:#757575; font-size:16px;">
              <span class="badge badge-primary" style="font-size:11px; vertical-align:middle;">{{ Auth::user()->role }}</span>
            </span>
          </li>
          <li>
            <form method="POST" action="{{ route('logout') }}" style="display:inline; margin:0;">
              @csrf
              <button type="submit"
                style="background:none; border:0; padding:0 0 3px 0; color:#757575; font-size:16px; text-transform:uppercase; cursor:pointer; outline:none;">Logout</button>
            </form>
          </li>
        @endauth
      </ul>
    </nav>
  </div>
</div>
<!-- Nav End -->
