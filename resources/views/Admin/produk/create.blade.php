@extends('Admin.layouts.master')

@section('title', 'Tambah Produk')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Tambah Produk</h5>
        <p class="mb-0">Form untuk menambahkan produk baru.</p>
      </div>
      <a href="{{ route('produk.index') }}" class="btn btn-primary">
        <i class="ti ti-arrow-left me-1"></i> Kembali
      </a>
    </div>

    @if ($dataKategori->isEmpty())
      <div class="alert alert-warning">
        Belum ada kategori. <a href="{{ route('kategori.create') }}" class="alert-link">Tambah kategori</a> terlebih dahulu sebelum membuat produk.
      </div>
    @endif

    <form action="{{ route('produk.store') }}" method="POST" novalidate>
      @csrf
      <div class="row">
        <div class="col-lg-4 col-sm-6">
          <div class="mb-3">
            <label for="nama_produk" class="form-label">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}"
              class="form-control @error('nama_produk') is-invalid @enderror">
            @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="kategori_id" class="form-label">Kategori</label>
            <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
              <option value="">-- Pilih Kategori --</option>
              @foreach ($dataKategori as $kategori)
                <option value="{{ $kategori->kategori_id }}" {{ old('kategori_id') == $kategori->kategori_id ? 'selected' : '' }}>
                  {{ $kategori->nama_kategori }}
                </option>
              @endforeach
            </select>
            @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="col-lg-4 col-sm-6">
          <div class="mb-3">
            <label for="harga" class="form-label">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" min="0" step="1" value="{{ old('harga') }}"
              class="form-control @error('harga') is-invalid @enderror">
            @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" id="stok" name="stok" min="0" step="1" value="{{ old('stok', 0) }}"
              class="form-control @error('stok') is-invalid @enderror">
            @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="col-lg-4 col-sm-12">
          <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi <span class="text-muted fw-normal">(opsional)</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
