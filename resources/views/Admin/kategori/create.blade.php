@extends('layouts.admin.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Tambah Kategori</h5>
        <p class="mb-0">Form untuk menambahkan kategori baru.</p>
      </div>
      <a href="{{ route('kategori.index') }}" class="btn btn-primary">
        <i class="ti ti-arrow-left me-1"></i> Kembali
      </a>
    </div>

    @include('Admin.partials.alerts')

    <form action="{{ route('kategori.store') }}" method="POST" novalidate>
      @csrf
      <div class="row">
        <div class="col-lg-6">
          <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}"
              class="form-control @error('nama_kategori') is-invalid @enderror">
            @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="target" class="form-label">Target</label>
            <select id="target" name="target" class="form-select @error('target') is-invalid @enderror">
              <option value="">-- Pilih --</option>
              <option value="Pria" {{ old('target') == 'Pria' ? 'selected' : '' }}>Pria</option>
              <option value="Wanita" {{ old('target') == 'Wanita' ? 'selected' : '' }}>Wanita</option>
              <option value="Unisex" {{ old('target') == 'Unisex' ? 'selected' : '' }}>Unisex</option>
            </select>
            @error('target') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi <span class="text-muted fw-normal">(opsional)</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
              <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="Nonaktif" {{ old('status', 'Aktif') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
