@extends('layouts.guest.app')

@section('title', 'Reset Password')

@push('styles')
  @include('Guest.auth._style')
@endpush

@section('content')
<div class="auth-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-7 col-lg-6">
        <div class="auth-card">
          <h2>Reset Password</h2>
          <p class="auth-sub">Buat password baru untuk akun Anda.</p>

          @include('layouts.guest.alerts')

          <form action="{{ route('password.update') }}" method="POST" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="email"
                class="form-control @error('email') is-invalid @enderror">
              @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
              <label for="password">Password Baru</label>
              <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" autofocus
                class="form-control @error('password') is-invalid @enderror">
              @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
              <label for="password_confirmation">Konfirmasi Password Baru</label>
              <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" autocomplete="new-password"
                class="form-control">
            </div>
            <button type="submit" class="btn btn-auth btn-block">Simpan Password Baru</button>
          </form>

          <p class="mt-3 mb-0 text-center"><a href="{{ route('login') }}">Kembali ke Login</a></p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
