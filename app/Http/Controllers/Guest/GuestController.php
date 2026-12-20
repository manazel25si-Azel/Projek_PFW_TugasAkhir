<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Support\Facades\DB;

class GuestController extends Controller
{
    /**
     * Halaman Home (/).
     */
    public function index()
    {
        // ELOQUENT: ulasan aktif + relasi produk & pelanggan (eager loading)
        $ulasan = Ulasan::with(['produk', 'pelanggan'])
            ->aktif()
            ->latest()
            ->take(10)
            ->get();

        $totalUlasan  = Ulasan::aktif()->count();
        $rataRating   = round((float) Ulasan::aktif()->avg('rating'), 1);

        // QUERY BUILDER: promo yang sedang berlangsung + JOIN ke produk
        $hariIni = now()->toDateString();

        $promo = DB::table('promo')
            ->join('produk', 'promo.produk_id', '=', 'produk.produk_id')
            ->where('promo.status', 'Aktif')
            ->where('produk.status', 'Aktif')
            ->whereDate('promo.tanggal_mulai', '<=', $hariIni)
            ->whereDate('promo.tanggal_selesai', '>=', $hariIni)
            ->select(
                'promo.promo_id',
                'promo.nama_promo',
                'promo.diskon_persen',
                'promo.tanggal_selesai',
                'produk.nama_produk',
                'produk.harga',
                DB::raw('produk.harga - (produk.harga * promo.diskon_persen / 100) AS harga_promo')
            )
            ->orderByDesc('promo.diskon_persen')
            ->limit(4)
            ->get();

        // Produk aktif + semua gambarnya (Pertemuan 13 - multiple upload)
        $produk = Produk::with('gambar')
            ->where('status', 'Aktif')
            ->latest()
            ->take(8)
            ->get();

        return view('Guest.home', compact('ulasan', 'totalUlasan', 'rataRating', 'promo', 'produk'));
    }
}
