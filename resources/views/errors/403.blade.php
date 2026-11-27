<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>403 - Akses Ditolak</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f7f9fc; display: flex; min-height: 100vh; align-items: center; justify-content: center; margin: 0; }
    .box { background: #fff; padding: 40px 50px; border-radius: 8px; box-shadow: 0 5px 25px rgba(0,0,0,.08); text-align: center; max-width: 460px; }
    h1 { font-size: 64px; margin: 0; color: #4F84C4; }
    p { color: #555; }
    a { display: inline-block; margin-top: 10px; padding: 10px 22px; background: #4F84C4; color: #fff; text-decoration: none; border-radius: 4px; }
  </style>
</head>
<body>
  <div class="box">
    <h1>403</h1>
    <h3>Akses Ditolak</h3>
    <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}</p>
    @auth
      <p>Login sebagai <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->role }})</p>
    @endauth
    <a href="{{ route('home') }}">Kembali ke Home</a>
  </div>
</body>
</html>
