{{-- Form bersama untuk create & edit ulasan. Variabel: $action, $ulasan (nullable) --}}
<div class="row">
  <div class="col-lg-4 col-sm-6">
    <div class="mb-3">
      <label for="produk_id" class="form-label">Produk</label>
      <select id="produk_id" name="produk_id" class="form-select @error('produk_id') is-invalid @enderror">
        <option value="">-- Pilih Produk --</option>
        @foreach ($dataProduk as $p)
          <option value="{{ $p->produk_id }}" {{ old('produk_id', $ulasan->produk_id ?? '') == $p->produk_id ? 'selected' : '' }}>{{ $p->nama_produk }}</option>
        @endforeach
      </select>
      @error('produk_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="pelanggan_id" class="form-label">Pelanggan</label>
      <select id="pelanggan_id" name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror">
        <option value="">-- Pilih Pelanggan --</option>
        @foreach ($dataPelanggan as $p)
          <option value="{{ $p->pelanggan_id }}" {{ old('pelanggan_id', $ulasan->pelanggan_id ?? '') == $p->pelanggan_id ? 'selected' : '' }}>{{ $p->first_name }} {{ $p->last_name }}</option>
        @endforeach
      </select>
      @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
  </div>

  <div class="col-lg-4 col-sm-6">
    <div class="mb-3">
      <label for="rating" class="form-label">Rating</label>
      <select id="rating" name="rating" class="form-select @error('rating') is-invalid @enderror">
        @for ($i = 5; $i >= 1; $i--)
          <option value="{{ $i }}" {{ old('rating', $ulasan->rating ?? 5) == $i ? 'selected' : '' }}>{{ $i }} - {{ str_repeat('★', $i) }}</option>
        @endfor
      </select>
      @error('rating') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
        <option value="Aktif" {{ old('status', $ulasan->status ?? 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="Nonaktif" {{ old('status', $ulasan->status ?? 'Aktif') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
      </select>
      @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
  </div>

  <div class="col-lg-4 col-sm-12">
    <div class="mb-3">
      <label for="komentar" class="form-label">Komentar</label>
      <textarea id="komentar" name="komentar" rows="5"
        class="form-control @error('komentar') is-invalid @enderror">{{ old('komentar', $ulasan->komentar ?? '') }}</textarea>
      @error('komentar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('ulasan.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
    </div>
  </div>
</div>
