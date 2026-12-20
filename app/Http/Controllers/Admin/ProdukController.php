<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\ProdukGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_produk' => 'required|max:150',
            'harga'       => 'required|numeric|min:0|max:9999999999',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|max:1000',
            'status' => 'required|in:Aktif,Nonaktif',

            // Pertemuan 13 - MULTIPLE FILE UPLOAD
            // 'gambar'   -> array berisi beberapa file (maks 5 sekali upload)
            // 'gambar.*' -> aturan untuk SETIAP file di dalam array
            'gambar'   => 'nullable|array|max:5',
            'gambar.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max'      => 'Nama produk maksimal 150 karakter.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'harga.min'            => 'Harga tidak boleh negatif.',
            'harga.max'            => 'Harga terlalu besar.',
            'stok.required'        => 'Stok wajib diisi.',
            'stok.integer'         => 'Stok harus berupa bilangan bulat.',
            'stok.min'             => 'Stok tidak boleh negatif.',
            'deskripsi.max'        => 'Deskripsi maksimal 1000 karakter.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status hanya boleh Aktif atau Nonaktif.',
            'gambar.array'         => 'Format upload gambar tidak valid.',
            'gambar.max'           => 'Maksimal 5 gambar sekali upload.',
            'gambar.*.image'       => 'Semua file harus berupa gambar.',
            'gambar.*.mimes'       => 'Format gambar harus jpeg, png, jpg, gif, atau webp.',
            'gambar.*.max'         => 'Ukuran setiap gambar maksimal 2 MB.',
        ];
    }

    public function index()
    {
        // withCount + with: ambil jumlah & gambar pertama tanpa query berulang (N+1)
        $data['dataProduk'] = Produk::with('gambar')->withCount('gambar')->get();
        return view('Admin.produk.index', $data);
    }

    public function create()
    {
        return view('Admin.produk.create');
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate($this->rules(), $this->messages());

        $data['nama_produk'] = $request->nama_produk;
        $data['harga']       = $request->harga;
        $data['stok']        = $request->stok;
        $data['deskripsi']   = $request->deskripsi;
        $data['status']      = $request->status;

        $produk = Produk::create($data);

        // Simpan semua gambar yang diupload
        $this->simpanGambar($request, $produk);

        return redirect()->route('produk.index')->with('success', 'Penambahan Data Berhasil!');
    }

    public function edit(string $id)
    {
        $data['dataProduk']   = Produk::with('gambar')->findOrFail($id);
        return view('Admin.produk.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $produk_id = $id;
        $produk = Produk::findOrFail($produk_id);

        $request->validate($this->rules(), $this->messages());

        $produk->nama_produk = $request->nama_produk;
        $produk->harga       = $request->harga;
        $produk->stok        = $request->stok;
        $produk->deskripsi   = $request->deskripsi;
        $produk->status      = $request->status;

        $produk->save();

        // Gambar baru DITAMBAHKAN ke gambar yang sudah ada (bukan mengganti)
        $this->simpanGambar($request, $produk);

        return redirect()->route('produk.index')->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        $produk = Produk::with('gambar')->findOrFail($id);

        // Hapus semua file fisik gambar dari storage.
        // Baris di tabel produk_gambar ikut terhapus otomatis (foreign key cascadeOnDelete).
        foreach ($produk->gambar as $gambar) {
            Storage::disk('public')->delete($gambar->path);
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Data berhasil dihapus');
    }

    /**
     * Hapus SATU gambar produk (tombol X di halaman edit).
     */
    public function destroyGambar(string $gambarId)
    {
        $gambar = ProdukGambar::findOrFail($gambarId);
        $produkId = $gambar->produk_id;

        Storage::disk('public')->delete($gambar->path); // hapus file fisik
        $gambar->delete();                             // hapus baris di database

        return redirect()->route('produk.edit', $produkId)->with('success', 'Gambar berhasil dihapus.');
    }

    /**
     * MULTIPLE FILE UPLOAD
     * $request->file('gambar') berisi ARRAY file -> di-loop satu per satu.
     * Setiap file: simpan ke storage/app/public/produk, lalu buat 1 baris di tabel produk_gambar.
     */
    private function simpanGambar(Request $request, Produk $produk): void
    {
        if (! $request->hasFile('gambar')) {
            return;
        }

        foreach ($request->file('gambar') as $file) {
            $path = $file->store('produk', 'public'); // contoh hasil: "produk/Xy9....jpg"

            $produk->gambar()->create([
                'path'      => $path,
                'nama_asli' => $file->getClientOriginalName(),
            ]);
        }
    }
}
