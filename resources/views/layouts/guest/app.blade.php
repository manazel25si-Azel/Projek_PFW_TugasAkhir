<!DOCTYPE html>
<html lang="id">
<head>
  @include('layouts.guest.css')
</head>

<body>
  @include('layouts.guest.nav')

  {{-- start main content --}}
  @yield('content')
  {{-- end main content --}}

  @include('layouts.guest.footer')

  @include('layouts.guest.js')
</body>
</html>
