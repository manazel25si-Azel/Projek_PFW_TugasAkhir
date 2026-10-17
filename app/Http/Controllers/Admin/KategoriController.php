<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    private function rules(?string $id = null): array
    {
        return [
            'nama_kategori' => [
                'required',
                'max:100',
                Rule::unique('kategori', 'nama_kategori')->ignore($id, 'kategori_id'),
            ],
            'deskripsi'     => 'nullable|max:1000',
        ];
    }

    private function messages(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max'      => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique'   => 'Nama kategori sudah ada.',
            'deskripsi.max'          => 'Deskripsi maksimal 1000 karakter.',
        ];
    }

    public function index()
    {
        $data['dataKategori'] = Kategori::withCount('produk')->get();
        return view('Admin.kategori.index', $data);
    }

    public function create()
    {
        return view('Admin.kategori.create');
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate($this->rules(), $this->messages());

        $data['nama_kategori'] = $request->nama_kategori;
        $data['deskripsi']     = $request->deskripsi;

        Kategori::create($data);

        return redirect()->route('kategori.index')->with('success', 'Penambahan Data Berhasil!');
    }

    public function edit(string $id)
    {
        $data['dataKategori'] = Kategori::findOrFail($id);
        return view('Admin.kategori.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $kategori_id = $id;
        $kategori = Kategori::findOrFail($kategori_id);

        $request->validate($this->rules($kategori_id), $this->messages());

        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->deskripsi     = $request->deskripsi;

        $kategori->save();

        return redirect()->route('kategori.index')->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);

        // Kategori yang masih dipakai produk tidak boleh dihapus (foreign key)
        if ($kategori->produk()->exists()) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Data berhasil dihapus');
    }
}
