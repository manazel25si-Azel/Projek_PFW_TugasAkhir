<!DOCTYPE html>
<html lang="id">
<head>
  @include('layouts.guest.css')
</head>

<body>
  @include('layouts.guest.nav')

  {{-- Pesan flash untuk halaman selain login/register (mis. setelah Login with Google ke Home) --}}
  @unless (request()->routeIs('login', 'register', 'password.*'))
    @if (session('success') || session('error'))
      <div style="position:fixed; top:90px; right:20px; z-index:2000; max-width:380px;">
        @include('layouts.guest.alerts')
      </div>
    @endif
  @endunless

  {{-- start main content --}}
  @yield('content')
  {{-- end main content --}}

  @include('layouts.guest.footer')

  @include('layouts.guest.js')
</body>
</html>
