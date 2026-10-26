<meta charset="utf-8">
<title>@yield('title', 'Home') - Lyamir</title>
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta content="Product Landing Page" name="keywords">
<meta content="Product Landing Page" name="description">

<!-- Favicon -->
<link href="{{ asset('GuestAssets/img/favicon.ico') }}" rel="icon">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css?family=Montserrat:400|Quicksand:500,600,700&display=swap" rel="stylesheet">

<!-- CSS Libraries -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="{{ asset('GuestAssets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

<!-- Template Stylesheet -->
<link href="{{ asset('GuestAssets/css/style.css') }}" rel="stylesheet">
@stack('styles')
