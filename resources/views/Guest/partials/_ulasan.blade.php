{{-- Partial: Ulasan (data dari Eloquent). Variabel: $ulasan, $totalUlasan, $rataRating --}}
<!-- Testimonials Start -->
<div id="testimonials">
    <div class="container">
        <div class="section-header">
            <h2>Ulasan Pelanggan</h2>
            <p>
                @if ($totalUlasan > 0)
                    Rata-rata rating {{ $rataRating }}/5 dari {{ $totalUlasan }} ulasan.
                @else
                    Belum ada ulasan.
                @endif
            </p>
        </div>
        @if ($ulasan->isNotEmpty())
            <div class="owl-carousel testimonials-carousel">
                @foreach ($ulasan as $item)
                    <div class="testimonial-item">
                        <div class="testimonial-img">
                            <img src="{{ asset('GuestAssets/img/testimonial-' . (($loop->index % 5) + 1) . '.jpg') }}" alt="{{ $item->nama_pelanggan }}">
                        </div>
                        <div class="testimonial-content">
                            <h3>{{ $item->nama_pelanggan }}</h3>
                            <h4>{{ $item->produk->nama_produk ?? '-' }}</h4>
                            <div class="testimonial-stars">{{ str_repeat('★', $item->rating) }}{{ str_repeat('☆', 5 - $item->rating) }}</div>
                            <p>{{ $item->komentar }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
<!-- Testimonials End -->
