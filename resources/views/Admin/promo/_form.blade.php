{{-- Form bersama untuk create & edit promo. Variabel: $promo (nullable, stdClass dari Query Builder) --}}
<div class="row">
  <div class="col-lg-4 col-sm-6">
    <div class="mb-3">
      <label for="produk_id" class="form-label">Produk</label>
      <select id="produk_id" name="produk_id" class="form-select @error('produk_id') is-invalid @enderror">
        <option value="">-- Pilih Produk --</option>
        @foreach ($dataProduk as $p)
          <option value="{{ $p->produk_id }}" {{ old('produk_id', $promo->produk_id ?? '') == $p->produk_id ? 'selected' : '' }}>{{ $p->nama_produk }}</option>
        @endforeach
      </select>
      @error('produk_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="nama_promo" class="form-label">Nama Promo</label>
      <input type="text" id="nama_promo" name="nama_promo" value="{{ old('nama_promo', $promo->nama_promo ?? '') }}"
        class="form-control @error('nama_promo') is-invalid @enderror">
      @error('nama_promo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
  </div>

  <div class="col-lg-4 col-sm-6">
    <div class="mb-3">
      <label for="diskon_persen" class="form-label">Diskon (%)</label>
      <input type="number" id="diskon_persen" name="diskon_persen" min="1" max="100" step="1"
        value="{{ old('diskon_persen', $promo->diskon_persen ?? '') }}"
        class="form-control @error('diskon_persen') is-invalid @enderror">
      @error('diskon_persen') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
      <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', $promo->tanggal_mulai ?? '') }}"
        class="form-control @error('tanggal_mulai') is-invalid @enderror">
      @error('tanggal_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
  </div>

  <div class="col-lg-4 col-sm-12">
    <div class="mb-3">
      <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
      <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', $promo->tanggal_selesai ?? '') }}"
        class="form-control @error('tanggal_selesai') is-invalid @enderror">
      @error('tanggal_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
        <option value="Aktif" {{ old('status', $promo->status ?? 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="Nonaktif" {{ old('status', $promo->status ?? 'Aktif') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
      </select>
      @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('promo.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
    </div>
  </div>
</div>
