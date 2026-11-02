<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Http\Request;

/**
 * CRUD Ulasan - memakai ELOQUENT ORM.
 * Relasi: Ulasan belongsTo Produk & Pelanggan.
 */
class UlasanController extends Controller
{
    private function rules(): array
    {
        return [
            'produk_id'    => 'required|exists:produk,produk_id',
            'pelanggan_id' => 'required|exists:pelanggan,pelanggan_id',
            'rating'       => 'required|integer|between:1,5',
            'komentar'     => 'required|max:1000',
            'status'       => 'required|in:Aktif,Nonaktif',
        ];
    }

    private function messages(): array
    {
        return [
            'produk_id.required'    => 'Produk wajib dipilih.',
            'produk_id.exists'      => 'Produk tidak ditemukan.',
            'pelanggan_id.required' => 'Pelanggan wajib dipilih.',
            'pelanggan_id.exists'   => 'Pelanggan tidak ditemukan.',
            'rating.required'       => 'Rating wajib diisi.',
            'rating.integer'        => 'Rating harus berupa angka.',
            'rating.between'        => 'Rating harus antara 1 sampai 5.',
            'komentar.required'     => 'Komentar wajib diisi.',
            'komentar.max'          => 'Komentar maksimal 1000 karakter.',
            'status.required'       => 'Status wajib dipilih.',
            'status.in'             => 'Status hanya boleh Aktif atau Nonaktif.',
        ];
    }

    public function index()
    {
        // Eager loading (with) menghindari masalah N+1 query
        $data['dataUlasan'] = Ulasan::with(['produk', 'pelanggan'])
            ->latest()
            ->get();

        return view('Admin.ulasan.index', $data);
    }

    public function create()
    {
        $data['dataProduk']    = Produk::where('status', 'Aktif')->orderBy('nama_produk')->get();
        $data['dataPelanggan'] = Pelanggan::where('status', 'Aktif')->orderBy('first_name')->get();

        return view('Admin.ulasan.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        // Mass assignment lewat $fillable
        Ulasan::create($validated);

        return redirect()->route('ulasan.index')->with('success', 'Penambahan Data Berhasil!');
    }

    public function edit(string $id)
    {
        $data['dataUlasan']    = Ulasan::findOrFail($id);
        $data['dataProduk']    = Produk::orderBy('nama_produk')->get();
        $data['dataPelanggan'] = Pelanggan::orderBy('first_name')->get();

        return view('Admin.ulasan.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $ulasan = Ulasan::findOrFail($id);

        $ulasan->update($request->validate($this->rules(), $this->messages()));

        return redirect()->route('ulasan.index')->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        Ulasan::findOrFail($id)->delete();

        return redirect()->route('ulasan.index')->with('success', 'Data berhasil dihapus');
    }
}
