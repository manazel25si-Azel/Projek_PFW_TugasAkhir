<!doctype html>
<html lang="id">

<head>
  @include('layouts.admin.css')
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    @include('layouts.admin.sidebar')

    <div class="body-wrapper">
      @include('layouts.admin.header')

      <div class="container-fluid">
        {{-- start main content --}}
        @yield('content')
        {{-- end main content --}}

        @include('layouts.admin.footer')
      </div>
    </div>
  </div>

  @include('layouts.admin.js')
</body>

</html>
