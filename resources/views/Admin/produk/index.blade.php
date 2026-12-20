@extends('layouts.admin.app')

@section('title', 'Data Produk')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Data Produk</h5>
        <p class="mb-0">List seluruh produk</p>
      </div>
      <a href="{{ route('produk.create') }}" class="btn btn-success text-white">
        <i class="ti ti-plus me-1"></i> Tambah Produk
      </a>
    </div>

    @include('Admin.partials.alerts')

    <div class="table-responsive">
      <table id="table-produk" class="table text-nowrap mb-0 align-middle">
        <thead class="text-dark fs-4">
          <tr>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">No</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Gambar</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Nama Produk</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Harga</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Stok</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Status</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Action</h6></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($dataProduk as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>
                @if ($item->gambar->isNotEmpty())
                  <img src="{{ $item->gambar->first()->url }}" alt="{{ $item->nama_produk }}" width="56" height="56"
                    class="rounded border" style="object-fit:cover;">
                  <div class="fs-2 text-muted">{{ $item->gambar_count }} gambar</div>
                @else
                  <span class="text-muted fs-2">Belum ada</span>
                @endif
              </td>
              <td>{{ $item->nama_produk }}</td>
              <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
              <td>{{ $item->stok }}</td>
              <td>
                <span class="badge rounded-3 fw-semibold {{ $item->status == 'Aktif' ? 'bg-success' : 'bg-danger' }}">{{ $item->status }}</span>
              </td>
              <td>
                <a href="{{ route('produk.edit', $item->produk_id) }}" class="btn btn-info btn-sm">
                  <i class="ti ti-edit me-1"></i> Edit
                </a>
                <form action="{{ route('produk.destroy', $item->produk_id) }}" method="POST" style="display:inline"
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
              <td colspan="7" class="text-center py-4">Belum ada data produk.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
