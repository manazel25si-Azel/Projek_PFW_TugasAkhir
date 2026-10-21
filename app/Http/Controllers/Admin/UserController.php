<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Aturan validasi (dipakai store & update).
     * - create : password wajib diisi
     * - update : password boleh kosong (kosong = password lama tidak diubah)
     */
    private function rules(?string $id = null): array
    {
        return [
            'name'     => 'required|string|max:100',
            'email'    => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id),
            ],
            'password' => $id === null
                ? 'required|min:8|confirmed'
                : 'nullable|min:8|confirmed',
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'      => 'Name wajib diisi.',
            'name.string'        => 'Name harus berupa teks.',
            'name.max'           => 'Name maksimal 100 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Email harus menggunakan format email yang valid.',
            'email.unique'       => 'Email sudah digunakan user lain.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama dengan password.',
        ];
    }

    /**
     * Daftar seluruh user.
     */
    public function index()
    {
        $data['dataUser'] = User::all();
        return view('Admin.user.index', $data);
    }

    /**
     * Form tambah user.
     */
    public function create()
    {
        return view('Admin.user.create');
    }

    /**
     * Simpan user baru.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate($this->rules(), $this->messages());

        $data['name']     = $request->name;
        $data['email']    = $request->email;
        $data['password'] = Hash::make($request->password);

        User::create($data);

        return redirect()->route('user.index')->with('success', 'Penambahan Data Berhasil!');
    }

    /**
     * Form edit user.
     */
    public function edit(string $id)
    {
        $data['dataUser'] = User::findOrFail($id);
        return view('Admin.user.edit', $data);
    }

    /**
     * Simpan perubahan user.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate($this->rules($id), $this->messages());

        $user->name  = $request->name;
        $user->email = $request->email;

        // password hanya diganti jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'Perubahan Data Berhasil!');
    }

    /**
     * Hapus user.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('user.index')->with('success', 'Data berhasil dihapus');
    }
}
