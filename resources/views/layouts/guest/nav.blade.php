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
        <li class="{{ request()->routeIs('login') ? 'menu-active' : '' }}"><a href="{{ route('login') }}">Login</a></li>
        <li class="{{ request()->routeIs('register') ? 'menu-active' : '' }}"><a href="{{ route('register') }}">Register</a></li>
      </ul>
    </nav>
  </div>
</div>
<!-- Nav End -->
