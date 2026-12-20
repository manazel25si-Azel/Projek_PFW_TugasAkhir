@extends('layouts.guest.app')

@section('title', 'Home')

@section('content')
@php
    // Data koleksi Lyamir untuk section Home & Features (gambar statis di public/GuestAssets/img/lyamir)
    $koleksi = [
        [
            'nama' => 'Levanora', 'warna' => '#2F5E99', 'tagline' => 'Fresh • Warm • Spicy',
            'kategori' => 'For Him & Unisex', 'ikon' => 'fa-snowflake', 'waktu' => 'All Season',
            'deskripsi' => 'Segar dan energik dengan sentuhan hangat yang dewasa. Cocok untuk kerja, nongkrong, sampai malam hari.',
            'top' => 'Apple, Italian Lemon, Sicilian Bergamot, Star Anise',
            'middle' => 'Plum, Orange Blossom, Cardamom',
            'base' => 'Musk, Amber, Moss, Driftwood',
            'gambar' => ['15ml' => 'levanora-15ml'],
        ],
        [
            'nama' => 'Celvagio', 'warna' => '#1F6B73', 'tagline' => 'Fresh • Citrusy • Clean',
            'kategori' => 'Unisex', 'ikon' => 'fa-sun', 'waktu' => 'Daytime',
            'deskripsi' => 'Citrus yang bersih dan ringan sejak semprotan pertama. Rapi, modern, dan nyaman dipakai seharian.',
            'top' => 'Sicilian Lemon, Green Apple, Bluebell',
            'middle' => 'Bamboo, Jasmine, White Rose',
            'base' => 'Cedarwood, Amber, Musk',
            'gambar' => ['15ml' => 'celvagio-15ml', '50ml' => 'celvagio-50ml'],
        ],
        [
            'nama' => 'Veltabris', 'warna' => '#9A5F2E', 'tagline' => 'Warm • Sweet • Cozy',
            'kategori' => 'Unisex', 'ikon' => 'fa-moon', 'waktu' => 'Evening Wear',
            'deskripsi' => 'Manis, hangat, dan elegan. Creamy dari honey dan coconut, ditutup vanilla dan sandalwood yang halus.',
            'top' => 'Apple, Rum',
            'middle' => 'Honey, Coconut',
            'base' => 'Vanilla, Sandalwood',
            'gambar' => ['15ml' => 'veltabris-15ml', '50ml' => 'veltabris-50ml'],
        ],
        [
            'nama' => 'Orlienne', 'warna' => '#6A4596', 'tagline' => 'Floral • Feminine • Elegant',
            'kategori' => 'Feminine', 'ikon' => 'fa-spa', 'waktu' => 'Daily Wear',
            'deskripsi' => 'Floral lembut yang anggun. Dibuka buah segar, mekar jadi bunga yang halus, lalu hangat dan creamy.',
            'top' => 'Pear, Tangerine, Bergamot',
            'middle' => 'Orange Blossom, Neroli, Jasmine Sambac',
            'base' => 'Bourbon Vanilla, Amber, White Musk, Benzoin',
            'gambar' => ['15ml' => 'orlienne-15ml'],
        ],
    ];
    $banner = ['levanora-15ml', 'celvagio-15ml', 'veltabris-15ml', 'orlienne-15ml', 'celvagio-50ml', 'veltabris-50ml'];
    $img = fn ($nama) => asset('GuestAssets/img/lyamir/' . $nama . '.jpg');
@endphp

@push('styles')
<style>
    /* ===== HOME: banner slider penuh selebar layar ===== */
        #header { padding: 30px 15px 20px; background: #faf8f4; }
    #header .lyamir-hero { position: relative; max-width: 1100px; margin: 0 auto;
                           border-radius: 14px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,.15); }
    #header .lyamir-hero .item img { width: 100%; display: block; }
    #header .owl-dots { position: absolute; left: 0; right: 0; bottom: 14px; text-align: center; }
    #header .owl-dot { display: inline-block; background: none; border: 0; padding: 0; outline: none; }
    #header .owl-dot span { display: inline-block; width: 9px; height: 9px; margin: 0 4px; border-radius: 10px;
                            background: rgba(255,255,255,.55); box-shadow: 0 1px 3px rgba(0,0,0,.4); transition: .3s; }
    #header .owl-dot.active span { width: 26px; background: #ffffff; }

    /* ===== FEATURES: koleksi aroma ===== */
    #feature { background: #faf8f4; }
    .keunggulan { display: flex; flex-wrap: wrap; justify-content: center; gap: 14px; margin-bottom: 45px; }
    .keunggulan span { background: #fff; border: 1px solid #eee3d0; border-radius: 30px; padding: 8px 18px; font-size: 14px; color: #6b5b45; }
    .keunggulan i { color: #c8a46a; margin-right: 6px; }
    .aroma-card { background: #fff; border-radius: 16px; overflow: hidden; height: 100%; display: flex; flex-direction: column;
                  box-shadow: 0 6px 22px rgba(0,0,0,.07); transition: transform .35s, box-shadow .35s; border-top: 4px solid var(--warna); }
    .aroma-card:hover { transform: translateY(-8px); box-shadow: 0 16px 34px rgba(0,0,0,.14); }
    .aroma-card .aroma-img { position: relative; overflow: hidden; aspect-ratio: 1/1; }
    .aroma-card .aroma-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s, opacity .3s; }
    .aroma-card:hover .aroma-img img { transform: scale(1.07); }
    .aroma-card .aroma-badge { position: absolute; top: 12px; left: 12px; background: rgba(255,255,255,.92); color: var(--warna);
                  font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 20px; }
    .aroma-card .ukuran { position: absolute; bottom: 12px; right: 12px; display: flex; gap: 6px; }
    .aroma-card .ukuran button { border: 0; border-radius: 20px; padding: 3px 12px; font-size: 12px; font-weight: 700;
                  background: rgba(255,255,255,.85); color: #333; cursor: pointer; }
    .aroma-card .ukuran button.active { background: var(--warna); color: #fff; }
    .aroma-card .aroma-body { padding: 20px 20px 22px; flex: 1; display: flex; flex-direction: column; }
    .aroma-card h3 { font-size: 26px; font-weight: 700; letter-spacing: 3px; color: var(--warna); margin: 0; text-transform: uppercase; }
    .aroma-card .tagline { font-size: 13px; letter-spacing: 2px; color: #888; text-transform: uppercase; margin-bottom: 10px; }
    .aroma-card .desc { font-size: 14px; color: #666; margin-bottom: 14px; }
    .aroma-card .notes { font-size: 13px; margin-bottom: 14px; }
    .aroma-card .notes div { padding: 6px 0; border-bottom: 1px dashed #eee; }
    .aroma-card .notes b { display: inline-block; width: 62px; color: var(--warna); font-size: 11px; letter-spacing: 1px; }
    .aroma-card .meta { margin-top: auto; display: flex; justify-content: space-between; font-size: 13px; color: #777; }
    .aroma-card .meta i { color: var(--warna); margin-right: 4px; }

    /* ===== HOW IT WORKS ===== */
    #process { background: #ffffff; }
    #products .product-single { height: 100%; }
    #process .process-col i { color: #C8A46A; }
    #process .process-col h2 { color: #1B2233; }
</style>
@endpush

<!-- Header Start (Home: slider banner Lyamir) -->
<div id="header">
    <div class="owl-carousel lyamir-hero">
        @foreach ($banner as $nama)
            <div class="item"><img src="{{ $img('banner-' . $nama) }}" alt="Lyamir {{ $nama }}"></div>
        @endforeach
    </div>
</div>
<!-- Header End-->

<!-- Feature Start (Koleksi aroma) -->
<div id="feature">
    <div class="container">
        <div class="section-header">
            <h2>The Lyamir Collection</h2>
            <p>Empat karakter aroma, satu kualitas Extrait de Parfum. Temukan wangi yang paling menggambarkan dirimu.</p>
        </div>

        <div class="keunggulan">
            <span><i class="fa fa-flask"></i>Extrait de Parfum</span>
            <span><i class="far fa-clock"></i>Long Lasting</span>
            <span><i class="fa fa-venus-mars"></i>Unisex & Feminine</span>
            <span><i class="fa fa-box-open"></i>Tersedia 15ml & 50ml</span>
        </div>

        <div class="row">
            @foreach ($koleksi as $k)
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="aroma-card" style="--warna: {{ $k['warna'] }}">
                        <div class="aroma-img">
                            <img id="aroma-{{ $loop->index }}" src="{{ $img('scene-' . reset($k['gambar'])) }}" alt="Lyamir {{ $k['nama'] }}">
                            <span class="aroma-badge">{{ $k['kategori'] }}</span>
                            <div class="ukuran">
                                @foreach ($k['gambar'] as $ml => $file)
                                    <button type="button" class="{{ $loop->first ? 'active' : '' }}"
                                        data-target="aroma-{{ $loop->parent->index }}" data-src="{{ $img('scene-' . $file) }}">{{ $ml }}</button>
                                @endforeach
                            </div>
                        </div>
                        <div class="aroma-body">
                            <h3>{{ $k['nama'] }}</h3>
                            <div class="tagline">{{ $k['tagline'] }}</div>
                            <p class="desc">{{ $k['deskripsi'] }}</p>
                            <div class="notes">
                                <div><b>TOP</b> {{ $k['top'] }}</div>
                                <div><b>MIDDLE</b> {{ $k['middle'] }}</div>
                                <div><b>BASE</b> {{ $k['base'] }}</div>
                            </div>
                            <div class="meta">
                                <span><i class="fa {{ $k['ikon'] }}"></i>{{ $k['waktu'] }}</span>
                                <span><i class="far fa-clock"></i>Long Lasting</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Feature End-->

<!-- Process Start-->
<div id="process">
    <div class="container">
        <div class="section-header">
            <h2>How It Works</h2>
            <p>Tiga langkah sederhana supaya wangi Lyamir bertahan sepanjang hari.</p>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="process-col">
                    <i class="fa fa-search"></i>
                    <h2>Pilih Aromamu</h2>
                    <p>Fresh untuk siang hari, warm untuk malam, atau floral untuk kesan anggun. Sesuaikan dengan karakter dan aktivitasmu.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-col">
                    <i class="fa fa-spray-can"></i>
                    <h2>Semprot di Titik Nadi</h2>
                    <p>Semprotkan di pergelangan tangan, leher, dan belakang telinga dari jarak sekitar 15 cm. Jangan digosok.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-col">
                    <i class="fa fa-heart"></i>
                    <h2>Nikmati Wanginya</h2>
                    <p>Rasakan perubahan aroma dari top, middle, hingga base notes yang bertahan lama dengan kesan akhir yang elegan.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Process End-->

@push('scripts')
<script>
    // Slider banner Home
    $('.lyamir-hero').owlCarousel({ items: 1, loop: true, autoplay: true, autoplayTimeout: 4500,
        autoplayHoverPause: true, smartSpeed: 800, dots: true, nav: false });

    // Tombol 15ml / 50ml di kartu koleksi: ganti gambar
    $('.aroma-card .ukuran button').on('click', function () {
        var $btn = $(this), $img = $('#' + $btn.data('target'));
        $btn.addClass('active').siblings().removeClass('active');
        $img.css('opacity', 0);
        setTimeout(function () { $img.attr('src', $btn.data('src')).css('opacity', 1); }, 200);
    });
</script>
@endpush


<!-- Products Start -->
<div id="products">
    <div class="container">
        <div class="section-header">
            <h2>Our Products</h2>
            <p>
                Koleksi Extrait de Parfum Lyamir. Klik thumbnail untuk melihat gambar lainnya.
            </p>
        </div>
        <div class="row">
            {{-- Data produk dari database, gambar dari storage (Pertemuan 13) --}}
            @forelse ($produk as $item)
                <div class="col-md-3 mb-4">
                    <div class="product-single">
                        <div class="product-img">
                            @if ($item->gambar->isNotEmpty())
                                {{-- gambar utama = gambar pertama --}}
                                <img id="gambar-utama-{{ $item->produk_id }}" src="{{ $item->gambar->first()->url }}"
                                    alt="{{ $item->nama_produk }}" style="width:100%; aspect-ratio:1/1; object-fit:cover; border-radius:6px;">
                            @else
                                <img src="{{ asset('GuestAssets/img/product-1.png') }}" alt="{{ $item->nama_produk }}">
                            @endif
                        </div>

                        {{-- thumbnail semua gambar: klik untuk ganti gambar utama --}}
                        @if ($item->gambar->count() > 1)
                            <div style="display:flex; gap:6px; justify-content:center; flex-wrap:wrap; margin-top:8px;">
                                @foreach ($item->gambar as $gambar)
                                    <img src="{{ $gambar->url }}" alt="" width="42" height="42"
                                        style="object-fit:cover; cursor:pointer; border:1px solid #ddd; border-radius:4px;"
                                        onclick="document.getElementById('gambar-utama-{{ $item->produk_id }}').src=this.src">
                                @endforeach
                            </div>
                        @endif

                        <div class="product-content">
                            <h2>{{ $item->nama_produk }}</h2>
                            <h3>Rp {{ number_format($item->harga, 0, ',', '.') }}</h3>
                            <a class="btn" href="#">Buy Now</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">Belum ada produk.</div>
            @endforelse
        </div>
    </div>
</div>
<!-- Products End -->


@include('Guest.partials._promo')

@include('Guest.partials._ulasan')


<!-- FAQ Start -->
<div id="faqs">
    <div class="container">
        <div class="section-header">
            <h2>Quick FAQs</h2>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec viverra at massa sit amet ultricies
            </p>
        </div>
        <div class="row align-items-center">
            <div class="col-md-7">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header">
                            <span>1</span>
                            <a class="card-link" data-toggle="collapse" href="#collapseOne">
                                Lorem ipsum dolor sit amet?
                            </a>
                        </div>
                        <div id="collapseOne" class="collapse" data-parent="#accordion">
                            <div class="card-body">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras felis nisi, sagittis quis arcu eu, luctus cursus ante. Nullam nec diam vitae dolor porta ullamcorper. Duis condimentum ante urna, quis scelerisque velit bibendum eu.
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <span>2</span>
                            <a class="card-link" data-toggle="collapse" href="#collapseTwo">
                                Maecenas libero magna accumsan quis?
                            </a>
                        </div>
                        <div id="collapseTwo" class="collapse" data-parent="#accordion">
                            <div class="card-body">
                                Maecenas libero magna, accumsan quis urna a, malesuada dictum risus. Duis placerat interdum sodales. Vivamus nec dignissim urna. Nulla tempor enim at viverra tempor.
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <span>3</span>
                            <a class="card-link" data-toggle="collapse" href="#collapseThree">
                                Vivamus condimentum pharetra odio at efficitur?
                            </a>
                        </div>
                        <div id="collapseThree" class="collapse" data-parent="#accordion">
                            <div class="card-body">
                                Vivamus condimentum pharetra odio at efficitur. Pellentesque condimentum erat a sapien maximus, sed tincidunt ante consectetur. In pulvinar blandit sagittis. Fusce a lorem eleifend, ornare sem eu, faucibus ligula.
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <span>4</span>
                            <a class="card-link" data-toggle="collapse" href="#collapseFour">
                                Mauris nec auctor sem?
                            </a>
                        </div>
                        <div id="collapseFour" class="collapse" data-parent="#accordion">
                            <div class="card-body">
                                Mauris nec auctor sem. In eu dui euismod, bibendum ex id, congue enim. Suspendisse potenti. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <span>5</span>
                            <a class="card-link" data-toggle="collapse" href="#collapseFive">
                                Aliquam massa purus fringilla sit amet eros sed?
                            </a>
                        </div>
                        <div id="collapseFive" class="collapse" data-parent="#accordion">
                            <div class="card-body">
                                Aliquam massa purus, fringilla sit amet eros sed, commodo consequat magna.
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
            
            <div class="col-md-5">
                <div class="contact-info">
                    <h2>Get in Touch</h2>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec viverra at massa sit amet ultricies
                    </p>
                    <h3><i class="fa fa-map-marker"></i>123 Trade Tower, Los Angeles, CA, USA</h3>
                    <h3><i class="fa fa-envelope"></i>email@example.com</h3>
                    <h3><i class="fa fa-phone"></i>+123-456-7890</h3>
                    <a class="btn" href="#">Contact Us</a>
                    <div class="social">
                        <a href=""><i class="fab fa-twitter"></i></a>
                        <a href=""><i class="fab fa-facebook"></i></a>
                        <a href=""><i class="fab fa-linkedin"></i></a>
                        <a href=""><i class="fab fa-instagram"></i></a>
                        <a href=""><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- FAQ Start -->
@endsection