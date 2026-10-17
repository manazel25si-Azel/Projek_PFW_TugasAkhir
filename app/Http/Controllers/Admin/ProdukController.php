<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    private function rules(): array
    {
        return [
            'kategori_id' => 'required|exists:kategori,kategori_id',
            'nama_produk' => 'required|max:150',
            'harga'       => 'required|numeric|min:0|max:9999999999',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|max:1000',
        ];
    }

    private function messages(): array
    {
        return [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists'   => 'Kategori yang dipilih tidak valid.',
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
        ];
    }

    public function index()
    {
        $data['dataProduk'] = Produk::with('kategori')->get();
        return view('Admin.produk.index', $data);
    }

    public function create()
    {
        $data['dataKategori'] = Kategori::orderBy('nama_kategori')->get();
        return view('Admin.produk.create', $data);
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate($this->rules(), $this->messages());

        $data['kategori_id'] = $request->kategori_id;
        $data['nama_produk'] = $request->nama_produk;
        $data['harga']       = $request->harga;
        $data['stok']        = $request->stok;
        $data['deskripsi']   = $request->deskripsi;

        Produk::create($data);

        return redirect()->route('produk.index')->with('success', 'Penambahan Data Berhasil!');
    }

    public function edit(string $id)
    {
        $data['dataProduk']   = Produk::findOrFail($id);
        $data['dataKategori'] = Kategori::orderBy('nama_kategori')->get();
        return view('Admin.produk.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $produk_id = $id;
        $produk = Produk::findOrFail($produk_id);

        $request->validate($this->rules(), $this->messages());

        $produk->kategori_id = $request->kategori_id;
        $produk->nama_produk = $request->nama_produk;
        $produk->harga       = $request->harga;
        $produk->stok        = $request->stok;
        $produk->deskripsi   = $request->deskripsi;

        $produk->save();

        return redirect()->route('produk.index')->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Data berhasil dihapus');
    }
}
