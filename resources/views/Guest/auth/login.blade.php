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
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username"
              class="form-control @error('username') is-invalid @enderror">
            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password"
              class="form-control @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
