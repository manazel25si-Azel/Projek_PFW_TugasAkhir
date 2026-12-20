@extends($layout)

@section('title', 'Profil Saya')

@section('content')
<div class="{{ $user->isAdmin() ? '' : 'container' }}" style="{{ $user->isAdmin() ? '' : 'padding-top:130px; padding-bottom:60px;' }}">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-1">Profil Saya</h5>
      <p class="mb-4">Perbarui foto profil Anda (Single File Upload).</p>

      @if ($user->isAdmin())
        @include('Admin.partials.alerts')
      @endif

      <div class="row align-items-center">
        {{-- Tampilkan foto: path di DB -> URL /storage/... --}}
        <div class="col-md-4 text-center mb-4">
          <img src="{{ $user->profile_picture_url }}" alt="Foto profil {{ $user->name }}"
            class="rounded-circle" width="160" height="160" style="object-fit:cover; border:4px solid #eef2f7;">
          <h5 class="mt-3 mb-0">{{ $user->name }}</h5>
          <p class="text-muted mb-0">{{ $user->email }}</p>
          <span class="badge bg-primary badge-primary">{{ $user->role }}</span>
        </div>

        <div class="col-md-8">
          {{-- enctype multipart/form-data WAJIB supaya file ikut terkirim --}}
          <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3 form-group">
              <label for="profile_picture" class="form-label">Pilih Foto Baru</label>
              <input type="file" id="profile_picture" name="profile_picture" accept="image/*"
                class="form-control @error('profile_picture') is-invalid @enderror">
              @error('profile_picture') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
              <small class="form-text text-muted">Format jpeg, png, jpg, gif, webp. Maksimal 2 MB.</small>
            </div>

            {{-- Preview sebelum upload --}}
            <img id="preview-foto" src="" alt="" class="rounded-circle mb-3" width="90" height="90"
              style="object-fit:cover; display:none;">

            <div>
              <button type="submit" class="btn btn-primary">Upload Foto</button>
            </div>
          </form>

          @if ($user->profile_picture)
            <form action="{{ route('profile.photo.destroy') }}" method="POST" class="mt-2"
              onsubmit="return confirm('Hapus foto profil?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Foto</button>
            </form>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('profile_picture').addEventListener('change', function (e) {
    const file = e.target.files[0];
    const img  = document.getElementById('preview-foto');
    if (file) { img.src = URL.createObjectURL(file); img.style.display = 'inline-block'; }
  });
</script>
@endsection
