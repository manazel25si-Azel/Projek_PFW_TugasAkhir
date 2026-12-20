<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Pertemuan 13 - SINGLE FILE UPLOAD (Update Photo Profile)
 * Dipakai oleh semua user yang sudah login (Admin & Pelanggan).
 */
class ProfileController extends Controller
{
    /**
     * Form profil + upload foto.
     * Admin memakai layout admin, Pelanggan memakai layout guest.
     */
    public function edit()
    {
        $user   = Auth::user();
        $layout = $user->isAdmin() ? 'layouts.admin.app' : 'layouts.guest.app';

        return view('profile.edit', compact('user', 'layout'));
    }

    /**
     * Simpan foto profil baru.
     * Alur: validasi -> hapus foto lama -> simpan file ke storage -> simpan PATH ke database.
     */
    public function updatePhoto(Request $request)
    {
        // 1. Validasi: wajib file gambar, maksimal 2 MB
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'profile_picture.required' => 'Silakan pilih foto terlebih dahulu.',
            'profile_picture.image'    => 'File harus berupa gambar.',
            'profile_picture.mimes'    => 'Format foto harus jpeg, png, jpg, gif, atau webp.',
            'profile_picture.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = Auth::user();

        // 2. Hapus foto lama dari storage (supaya tidak menumpuk file sampah)
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        // 3. Simpan file ke storage/app/public/profile_pictures dengan nama acak (unik)
        //    store() mengembalikan PATH relatif, contoh: "profile_pictures/AbC123....jpg"
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');

        // 4. Simpan PATH-nya saja ke kolom users.profile_picture
        $user->profile_picture = $path;
        $user->save();

        return back()->with('success', 'Foto profil berhasil diperbarui!');
    }

    /**
     * Hapus foto profil (kembali ke foto default).
     */
    public function destroyPhoto()
    {
        $user = Auth::user();

        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
            $user->profile_picture = null;
            $user->save();
        }

        return back()->with('success', 'Foto profil dihapus.');
    }
}
