@extends('layouts.guest.app')

@section('title', 'Lupa Password')

@push('styles')
  @include('Guest.auth._style')
@endpush

@section('content')
<div class="auth-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="auth-card">
          <h2>Lupa Password</h2>
          <p class="auth-sub">Masukkan email akun Anda. Kami akan mengirim link untuk mengatur password baru.</p>

          @include('layouts.guest.alerts')

          <form action="{{ route('password.email') }}" method="POST" novalidate>
            @csrf
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com"
                autocomplete="email" autofocus
                class="form-control @error('email') is-invalid @enderror">
              @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-auth btn-block">Kirim Link Reset</button>
          </form>

          <p class="mt-3 mb-0 text-center"><a href="{{ route('login') }}">Kembali ke Login</a></p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
