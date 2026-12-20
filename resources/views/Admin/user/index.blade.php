@extends('layouts.admin.app')

@section('title', 'Data User')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Data User</h5>
        <p class="mb-0">List data seluruh user</p>
      </div>
      <a href="{{ route('user.create') }}" class="btn btn-success text-white">
        <i class="ti ti-plus me-1"></i> Tambah User
      </a>
    </div>

    @include('Admin.partials.alerts')

    <div class="table-responsive">
      <table id="table-user" class="table text-nowrap mb-0 align-middle">
        <thead class="text-dark fs-4">
          <tr>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">No</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Foto</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Name</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Email</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Role</h6></th>
            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Action</h6></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($dataUser as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>
                <img src="{{ $item->profile_picture_url }}" alt="Foto {{ $item->name }}" width="40" height="40"
                  class="rounded-circle" style="object-fit:cover;">
              </td>
              <td>{{ $item->name }}</td>
              <td>{{ $item->email }}</td>
              <td>
                <span class="badge {{ $item->isAdmin() ? 'bg-primary' : 'bg-secondary' }}">{{ $item->role }}</span>
              </td>
              <td>
                <a href="{{ route('user.edit', $item->id) }}" class="btn btn-info btn-sm">
                  <i class="ti ti-edit me-1"></i> Edit
                </a>
                @if ($item->id !== auth()->id())
                <form action="{{ route('user.destroy', $item->id) }}" method="POST" style="display:inline"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">
                    <i class="ti ti-trash me-1"></i> Hapus
                  </button>
                </form>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-4">Belum ada data user.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
