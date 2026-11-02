@extends('layouts.admin.app')

@section('title', 'Edit Promo')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h5 class="card-title fw-semibold mb-1">Edit Promo</h5>
        <p class="mb-0">Form untuk mengubah data promo.</p>
      </div>
      <a href="{{ route('promo.index') }}" class="btn btn-primary">
        <i class="ti ti-arrow-left me-1"></i> Kembali
      </a>
    </div>

    @include('Admin.partials.alerts')

    <form action="{{ route('promo.update', $dataPromo->promo_id) }}" method="POST" novalidate>
      @csrf
      @method('PUT')
      @include('Admin.promo._form', ['promo' => $dataPromo])
    </form>
  </div>
</div>
@endsection
