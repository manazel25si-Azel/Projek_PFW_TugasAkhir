@extends('layouts.admin.app')

@section('title', 'Data Promo')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Data Promo</h5>
        <p class="mb-0">Promo diskon per produk <span class="badge bg-warning text-dark">Query Builder</span></p>
      </div>
      <a href="{{ route('promo.create') }}" class="btn btn-success text-white">
        <i class="ti ti-plus me-1"></i> Tambah Promo
      </a>
    </div>

    @include('Admin.partials.alerts')

    <div class="table-responsive">
      <table class="table text-nowrap mb-0 align-middle">
        <thead class="text-dark fs-4">
          <tr>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">No</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Nama Promo</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Produk</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Diskon</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Periode</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Status</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Action</h6></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($dataPromo as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $item->nama_promo }}</td>
              <td>{{ $item->nama_produk }}</td>
              <td>{{ $item->diskon_persen }}%</td>
              <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/Y') }}</td>
              <td>
                <span class="badge rounded-3 fw-semibold {{ $item->status == 'Aktif' ? 'bg-success' : 'bg-danger' }}">{{ $item->status }}</span>
              </td>
              <td>
                <a href="{{ route('promo.edit', $item->promo_id) }}" class="btn btn-info btn-sm">
                  <i class="ti ti-edit me-1"></i> Edit
                </a>
                <form action="{{ route('promo.destroy', $item->promo_id) }}" method="POST" style="display:inline"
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
              <td colspan="7" class="text-center py-4">Belum ada data promo.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
