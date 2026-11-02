{{-- Partial: Promo (data dari Query Builder). Variabel: $promo --}}
<!-- Promo Start -->
<div id="promo">
    <div class="container">
        <div class="section-header">
            <h2>Promo Spesial</h2>
            <p>Penawaran diskon yang sedang berlangsung, jangan sampai terlewat.</p>
        </div>
        <div class="row">
            @forelse ($promo as $item)
                <div class="col-md-3">
                    <div class="promo-card">
                        <span class="promo-badge">-{{ $item->diskon_persen }}%</span>
                        <h3>{{ $item->nama_promo }}</h3>
                        <h4>{{ $item->nama_produk }}</h4>
                        <p class="promo-old">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        <p class="promo-price">Rp {{ number_format($item->harga_promo, 0, ',', '.') }}</p>
                        <small>Berlaku sampai {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}</small>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>Belum ada promo yang sedang berlangsung.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
<!-- Promo End -->
