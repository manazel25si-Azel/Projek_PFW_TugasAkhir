@extends('layouts.admin.app')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Edit Pelanggan</h5>
        <p class="mb-0">Form untuk mengubah data pelanggan.</p>
      </div>
      <a href="{{ route('pelanggan.index') }}" class="btn btn-primary">
        <i class="ti ti-arrow-left me-1"></i> Kembali
      </a>
    </div>

    @include('Admin.partials.alerts')

    <form action="{{ route('pelanggan.update', $dataPelanggan->pelanggan_id) }}" method="POST" novalidate>
      @csrf
      @method('PUT')
      <div class="row">
        <div class="col-lg-4 col-sm-6">
          <div class="mb-3">
            <label for="first_name" class="form-label">First name</label>
            <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $dataPelanggan->first_name) }}"
              class="form-control @error('first_name') is-invalid @enderror">
            @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="last_name" class="form-label">Last name</label>
            <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $dataPelanggan->last_name) }}"
              class="form-control @error('last_name') is-invalid @enderror">
            @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="col-lg-4 col-sm-6">
          <div class="mb-3">
            <label for="birthday" class="form-label">Birthday</label>
            <input type="date" id="birthday" name="birthday" value="{{ old('birthday', $dataPelanggan->birthday) }}"
              class="form-control @error('birthday') is-invalid @enderror">
            @error('birthday') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="gender" class="form-label">Gender</label>
            <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
              <option value="">-- Pilih --</option>
              <option value="Male" {{ old('gender', $dataPelanggan->gender) == 'Male' ? 'selected' : '' }}>Male</option>
              <option value="Female" {{ old('gender', $dataPelanggan->gender) == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
            @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="col-lg-4 col-sm-12">
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="text" id="email" name="email" value="{{ old('email', $dataPelanggan->email) }}"
              class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $dataPelanggan->phone) }}"
              class="form-control @error('phone') is-invalid @enderror">
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
              <option value="Aktif" {{ old('status', $dataPelanggan->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="Nonaktif" {{ old('status', $dataPelanggan->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div>
            <button type="submit" class="btn btn-info">Simpan Perubahan</button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
