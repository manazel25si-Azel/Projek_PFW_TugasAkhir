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
            'target'        => 'required|in:Pria,Wanita,Unisex',
            'deskripsi'     => 'nullable|max:1000',
            'status' => 'required|in:Aktif,Nonaktif',
        ];
    }

    private function messages(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max'      => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique'   => 'Nama kategori sudah ada.',
            'target.required'        => 'Target kategori wajib dipilih.',
            'target.in'              => 'Target hanya boleh Pria, Wanita, atau Unisex.',
            'deskripsi.max'          => 'Deskripsi maksimal 1000 karakter.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status hanya boleh Aktif atau Nonaktif.',
        ];
    }

    public function index()
    {
        $data['dataKategori'] = Kategori::all();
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
        $data['target']        = $request->target;
        $data['deskripsi']     = $request->deskripsi;
        $data['status']        = $request->status;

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
        $kategori->target        = $request->target;
        $kategori->deskripsi     = $request->deskripsi;
        $kategori->status        = $request->status;

        $kategori->save();

        return redirect()->route('kategori.index')->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);

        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Data berhasil dihapus');
    }
}
