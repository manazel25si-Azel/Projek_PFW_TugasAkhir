@extends('layouts.admin.app')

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

    @include('Admin.partials.alerts')

    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" novalidate>
      @csrf
      <div class="row">
        <div class="col-lg-4 col-sm-6">
          <div class="mb-3">
            <label for="nama_produk" class="form-label">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}"
              class="form-control @error('nama_produk') is-invalid @enderror">
            @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
          <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
              <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="Nonaktif" {{ old('status', 'Aktif') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        {{-- ===== MULTIPLE FILE UPLOAD  ===== --}}
        <div class="col-12">
          <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Produk <span class="text-muted fw-normal">(bisa pilih lebih dari 1)</span></label>
            {{-- name="gambar[]" -> dikirim sebagai ARRAY, atribut multiple -> boleh pilih banyak file --}}
            <input type="file" id="gambar" name="gambar[]" multiple accept="image/*"
              class="form-control @error('gambar') is-invalid @enderror @error('gambar.*') is-invalid @enderror">
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @error('gambar.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Format jpeg, png, jpg, gif, webp. Maks 2 MB per gambar, maks 5 gambar sekali upload.</div>
            <div id="preview-gambar" class="d-flex flex-wrap gap-2 mt-2"></div>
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
<script>
  // Preview semua gambar yang dipilih sebelum diupload
  document.getElementById('gambar').addEventListener('change', function (e) {
    const box = document.getElementById('preview-gambar');
    box.innerHTML = '';
    Array.from(e.target.files).forEach(function (file) {
      const img = document.createElement('img');
      img.src = URL.createObjectURL(file);
      img.width = 90; img.height = 90;
      img.className = 'rounded border';
      img.style.objectFit = 'cover';
      box.appendChild(img);
    });
  });
</script>
@endsection
