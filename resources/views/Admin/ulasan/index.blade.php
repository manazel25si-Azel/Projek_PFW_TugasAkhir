@extends('layouts.admin.app')

@section('title', 'Data Ulasan')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Data Ulasan</h5>
        <p class="mb-0">Ulasan pelanggan terhadap produk <span class="badge bg-primary">Eloquent</span></p>
      </div>
      <a href="{{ route('ulasan.create') }}" class="btn btn-success text-white">
        <i class="ti ti-plus me-1"></i> Tambah Ulasan
      </a>
    </div>

    @include('Admin.partials.alerts')

    <div class="table-responsive">
      <table class="table text-nowrap mb-0 align-middle">
        <thead class="text-dark fs-4">
          <tr>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">No</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Produk</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Pelanggan</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Rating</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Komentar</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Status</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Action</h6></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($dataUlasan as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $item->produk->nama_produk ?? '-' }}</td>
              <td>{{ $item->nama_pelanggan ?: '-' }}</td>
              <td>{{ $item->rating }}/5</td>
              <td>{{ \Illuminate\Support\Str::limit($item->komentar, 50) }}</td>
              <td>
                <span class="badge rounded-3 fw-semibold {{ $item->status == 'Aktif' ? 'bg-success' : 'bg-danger' }}">{{ $item->status }}</span>
              </td>
              <td>
                <a href="{{ route('ulasan.edit', $item->ulasan_id) }}" class="btn btn-info btn-sm">
                  <i class="ti ti-edit me-1"></i> Edit
                </a>
                <form action="{{ route('ulasan.destroy', $item->ulasan_id) }}" method="POST" style="display:inline"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">
                    <i class="ti ti-trash me-1"></i> Hapus
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-4">Belum ada data ulasan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
