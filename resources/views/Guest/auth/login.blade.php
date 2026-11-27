@extends('layouts.guest.app')

@section('title', 'Login')

@push('styles')
  @include('Guest.auth._style')
@endpush

@section('content')
<div class="auth-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="auth-card">
          <h2>Login</h2>
          <p class="auth-sub">Silakan masuk untuk melanjutkan.</p>

          @include('layouts.guest.alerts')

          <form action="{{ route('login.process') }}" method="POST" novalidate>
            @csrf
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com"
              autocomplete="email" autofocus
              class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password"
              autocomplete="current-password"
              class="form-control @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="form-group d-flex justify-content-between align-items-center">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
              <label class="form-check-label mb-0" for="remember" style="font-weight:400;">Ingat saya</label>
            </div>
            <a href="{{ route('password.request') }}">Lupa password?</a>
          </div>
            <button type="submit" class="btn btn-auth btn-block">Login</button>
          </form>

          <p class="mt-3 mb-0 text-center">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
