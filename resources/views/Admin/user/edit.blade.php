@extends('layouts.admin.app')

@section('title', 'Edit User')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Edit User</h5>
        <p class="mb-0">Form untuk mengubah data user.</p>
      </div>
      <a href="{{ route('user.index') }}" class="btn btn-primary">
        <i class="ti ti-arrow-left me-1"></i> Kembali
      </a>
    </div>

    @include('Admin.partials.alerts')

    <form action="{{ route('user.update', $dataUser->id) }}" method="POST" novalidate>
      @csrf
      @method('PUT')
      <div class="row">
        <div class="col-lg-6">
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $dataUser->name) }}"
              class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $dataUser->email) }}"
              class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
              <option value="">-- Pilih Role --</option>
              @foreach (\App\Models\User::ROLES as $role)
                <option value="{{ $role }}" @selected(old('role', $dataUser->role) === $role)>{{ $role }}</option>
              @endforeach
            </select>
            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="col-lg-6">
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password"
              class="form-control @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Kosongkan jika tidak ingin mengubah password.</div>
          </div>
          <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
              class="form-control">
          </div>
          <div>
            <button type="submit" class="btn btn-info">Simpan Perubahan</button>
            <a href="{{ route('user.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
