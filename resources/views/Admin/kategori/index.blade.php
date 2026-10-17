@extends('Admin.layouts.master')

@section('title', 'Data Kategori')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Data Kategori</h5>
        <p class="mb-0">List seluruh kategori produk</p>
      </div>
      <a href="{{ route('kategori.create') }}" class="btn btn-success text-white">
        <i class="ti ti-plus me-1"></i> Tambah Kategori
      </a>
    </div>

    @include('Admin.partials.alerts')

    <div class="table-responsive">
      <table id="table-kategori" class="table text-nowrap mb-0 align-middle">
        <thead class="text-dark fs-4">
          <tr>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">No</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Nama Kategori</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Target</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Deskripsi</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Status</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Action</h6></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($dataKategori as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $item->nama_kategori }}</td>
              <td>
                <span class="badge rounded-3 fw-semibold {{ $item->target == 'Pria' ? 'bg-info' : ($item->target == 'Wanita' ? 'bg-danger' : 'bg-success') }}">{{ $item->target }}</span>
              </td>
              <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 60) }}</td>
              <td>
                <span class="badge rounded-3 fw-semibold {{ $item->status == 'Aktif' ? 'bg-success' : 'bg-danger' }}">{{ $item->status }}</span>
              </td>
              <td>
                <a href="{{ route('kategori.edit', $item->kategori_id) }}" class="btn btn-info btn-sm">
                  <i class="ti ti-edit me-1"></i> Edit
                </a>
                <form action="{{ route('kategori.destroy', $item->kategori_id) }}" method="POST" style="display:inline"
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
              <td colspan="6" class="text-center py-4">Belum ada data kategori.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
