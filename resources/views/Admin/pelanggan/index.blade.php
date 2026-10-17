@extends('Admin.layouts.master')

@section('title', 'Data Pelanggan')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Data Pelanggan</h5>
        <p class="mb-0">List data seluruh pelanggan</p>
      </div>
      <a href="{{ route('pelanggan.create') }}" class="btn btn-success text-white">
        <i class="ti ti-plus me-1"></i> Tambah Pelanggan
      </a>
    </div>

    @include('Admin.partials.alerts')

    <div class="table-responsive">
      <table id="table-pelanggan" class="table text-nowrap mb-0 align-middle">
        <thead class="text-dark fs-4">
          <tr>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">First Name</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Last Name</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Birthday</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Gender</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Email</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Phone</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Status</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Action</h6></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($dataPelanggan as $item)
            <tr>
              <td>{{ $item->first_name }}</td>
              <td>{{ $item->last_name }}</td>
              <td>{{ $item->birthday }}</td>
              <td>{{ $item->gender }}</td>
              <td>{{ $item->email }}</td>
              <td>{{ $item->phone }}</td>
              <td>
                <span class="badge rounded-3 fw-semibold {{ $item->status == 'Aktif' ? 'bg-success' : 'bg-danger' }}">{{ $item->status }}</span>
              </td>
              <td>
                <a href="{{ route('pelanggan.edit', $item->pelanggan_id) }}" class="btn btn-info btn-sm">
                  <i class="ti ti-edit me-1"></i> Edit
                </a>
                <form action="{{ route('pelanggan.destroy', $item->pelanggan_id) }}" method="POST" style="display:inline"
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
              <td colspan="8" class="text-center py-4">Belum ada data pelanggan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
