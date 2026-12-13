<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\PromoBaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * CRUD Promo - memakai QUERY BUILDER (DB::table), tanpa Model.
 * Relasi: promo.produk_id -> produk.produk_id (di-JOIN manual).
 */
class PromoController extends Controller
{
    private function rules(): array
    {
        return [
            'produk_id'       => 'required|exists:produk,produk_id',
            'nama_promo'      => 'required|max:100',
            'diskon_persen'   => 'required|integer|between:1,100',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status'          => 'required|in:Aktif,Nonaktif',
        ];
    }

    private function messages(): array
    {
        return [
            'produk_id.required'             => 'Produk wajib dipilih.',
            'produk_id.exists'               => 'Produk tidak ditemukan.',
            'nama_promo.required'            => 'Nama promo wajib diisi.',
            'nama_promo.max'                 => 'Nama promo maksimal 100 karakter.',
            'diskon_persen.required'         => 'Diskon wajib diisi.',
            'diskon_persen.integer'          => 'Diskon harus berupa bilangan bulat.',
            'diskon_persen.between'          => 'Diskon harus antara 1 sampai 100 persen.',
            'tanggal_mulai.required'         => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date'             => 'Tanggal mulai tidak valid.',
            'tanggal_selesai.required'       => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.date'           => 'Tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'status.required'                => 'Status wajib dipilih.',
            'status.in'                      => 'Status hanya boleh Aktif atau Nonaktif.',
        ];
    }

    public function index()
    {
        // SELECT ... FROM promo INNER JOIN produk ON ... ORDER BY ...
        $data['dataPromo'] = DB::table('promo')
            ->join('produk', 'promo.produk_id', '=', 'produk.produk_id')
            ->select('promo.*', 'produk.nama_produk', 'produk.harga')
            ->orderByDesc('promo.promo_id')
            ->get();

        return view('Admin.promo.index', $data);
    }

    public function create()
    {
        $data['dataProduk'] = DB::table('produk')
            ->where('status', 'Aktif')
            ->orderBy('nama_produk')
            ->get();

        return view('Admin.promo.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        // Query Builder tidak mengisi timestamps otomatis
        $promoId = DB::table('promo')->insertGetId($validated + [
            'created_at' => now(),
            'updated_at' => now(),
        ], 'promo_id');

        $pesan = 'Penambahan Data Berhasil!';

        // KONDISI CUSTOM: promo baru berstatus Aktif -> email ke semua Pelanggan
        if ($validated['status'] === 'Aktif') {
            $pesan .= ' ' . $this->kirimEmailPromo($promoId);
        }

        return redirect()->route('promo.index')->with('success', $pesan);
    }

    /**
     * Kirim email PromoBaru ke seluruh user ber-role Pelanggan.
     */
    private function kirimEmailPromo(int $promoId): string
    {
        $promo = DB::table('promo')
            ->join('produk', 'promo.produk_id', '=', 'produk.produk_id')
            ->select('promo.*', 'produk.nama_produk', 'produk.harga')
            ->where('promo.promo_id', $promoId)
            ->first();

        $pelanggan = User::where('role', User::ROLE_PELANGGAN)->get();

        if ($pelanggan->isEmpty()) {
            return 'Belum ada Pelanggan untuk dikirimi email promo.';
        }

        try {
            Notification::send($pelanggan, new PromoBaru($promo));
            return 'Email promo dikirim ke ' . $pelanggan->count() . ' pelanggan.';
        } catch (\Throwable $e) {
            report($e);
            return 'Namun email promo gagal dikirim (cek konfigurasi MAIL di .env).';
        }
    }

    public function edit(string $id)
    {
        $promo = DB::table('promo')->where('promo_id', $id)->first();
        abort_if($promo === null, 404);

        $data['dataPromo']  = $promo;
        $data['dataProduk'] = DB::table('produk')->orderBy('nama_produk')->get();

        return view('Admin.promo.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        abort_unless(DB::table('promo')->where('promo_id', $id)->exists(), 404);

        $validated = $request->validate($this->rules(), $this->messages());

        DB::table('promo')
            ->where('promo_id', $id)
            ->update($validated + ['updated_at' => now()]);

        return redirect()->route('promo.index')->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        $deleted = DB::table('promo')->where('promo_id', $id)->delete();
        abort_if($deleted === 0, 404);

        return redirect()->route('promo.index')->with('success', 'Data berhasil dihapus');
    }
}
