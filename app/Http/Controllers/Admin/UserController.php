<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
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
            'role'     => ['required', Rule::in(User::ROLES)],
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
            'role.required'      => 'Role wajib dipilih.',
            'role.in'            => 'Role tidak valid.',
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
        $data['role']     = $request->role;

        $user = User::create($data);

        // Kirim notifikasi email ke user baru (berisi link reset password)
        try {
            $user->notify(new WelcomeUser(Password::createToken($user)));
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('user.index')
                ->with('success', 'Penambahan Data Berhasil! (email gagal dikirim, cek konfigurasi MAIL di .env)');
        }

        return redirect()->route('user.index')->with('success', 'Penambahan Data Berhasil! Email dikirim ke ' . $user->email);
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

        // Admin tidak boleh menurunkan role akunnya sendiri (supaya tidak terkunci dari area admin)
        if ($user->id === Auth::id() && $request->role !== User::ROLE_ADMIN) {
            return back()->withInput()
                ->withErrors(['role' => 'Anda tidak dapat mengubah role akun Anda sendiri.']);
        }

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->role  = $request->role;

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

        // Admin tidak boleh menghapus akunnya sendiri
        if ($user->id === Auth::id()) {
            return redirect()->route('user.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'Data berhasil dihapus');
    }
}
