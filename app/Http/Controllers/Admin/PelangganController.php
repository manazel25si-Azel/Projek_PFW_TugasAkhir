<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    /**
     * Aturan validasi (dipakai store & update).
     * $id diisi saat update agar email milik data itu sendiri tidak dianggap duplikat.
     */
    private function rules(?string $id = null): array
    {
        return [
            'first_name' => 'required|max:100',
            'last_name'  => 'required|max:100',
            'birthday'   => 'required|date',
            'gender'     => 'required|in:Male,Female',
            'email'      => [
                'required',
                'email',
                'max:255',
                Rule::unique('pelanggan', 'email')->ignore($id, 'pelanggan_id'),
            ],
            'phone'      => 'required|numeric|max_digits:20',
            'status' => 'required|in:Aktif,Nonaktif',
        ];
    }

    private function messages(): array
    {
        return [
            'first_name.required' => 'First name wajib diisi.',
            'first_name.max'      => 'First name maksimal 100 karakter.',
            'last_name.required'  => 'Last name wajib diisi.',
            'last_name.max'       => 'Last name maksimal 100 karakter.',
            'birthday.required'   => 'Birthday wajib diisi.',
            'birthday.date'       => 'Birthday harus berupa tanggal yang valid.',
            'gender.required'     => 'Gender wajib dipilih.',
            'gender.in'           => 'Gender hanya boleh Male atau Female.',
            'email.required'      => 'Email wajib diisi.',
            'email.email'         => 'Email harus menggunakan format email yang valid.',
            'email.unique'        => 'Email sudah digunakan pelanggan lain.',
            'phone.required'      => 'Phone wajib diisi.',
            'phone.numeric'       => 'Phone harus berupa angka.',
            'phone.max_digits'    => 'Phone maksimal 20 digit.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status hanya boleh Aktif atau Nonaktif.',
        ];
    }

    /**
     * Daftar seluruh pelanggan.
     */
    public function index()
    {
        $data['dataPelanggan'] = Pelanggan::all();
        return view('Admin.pelanggan.index', $data);
    }

    /**
     * Form tambah pelanggan.
     */
    public function create()
    {
        return view('Admin.pelanggan.create');
    }

    /**
     * Simpan pelanggan baru.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate($this->rules(), $this->messages());

        $data['first_name'] = $request->first_name;
        $data['last_name']  = $request->last_name;
        $data['birthday']   = $request->birthday;
        $data['gender']     = $request->gender;
        $data['email']      = $request->email;
        $data['phone']      = $request->phone;
        $data['status']     = $request->status;

        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('success', 'Penambahan Data Berhasil!');
    }

    /**
     * Form edit pelanggan.
     */
    public function edit(string $id)
    {
        $data['dataPelanggan'] = Pelanggan::findOrFail($id);
        return view('Admin.pelanggan.edit', $data);
    }

    /**
     * Simpan perubahan pelanggan.
     */
    public function update(Request $request, string $id)
    {
        $pelanggan_id = $id;
        $pelanggan = Pelanggan::findOrFail($pelanggan_id);

        $request->validate($this->rules($pelanggan_id), $this->messages());

        $pelanggan->first_name = $request->first_name;
        $pelanggan->last_name  = $request->last_name;
        $pelanggan->birthday   = $request->birthday;
        $pelanggan->gender     = $request->gender;
        $pelanggan->email      = $request->email;
        $pelanggan->phone      = $request->phone;
        $pelanggan->status     = $request->status;

        $pelanggan->save();

        return redirect()->route('pelanggan.index')->with('success', 'Perubahan Data Berhasil!');
    }

    /**
     * Hapus pelanggan.
     */
    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Data berhasil dihapus');
    }
}
