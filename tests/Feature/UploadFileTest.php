<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pertemuan 13 - pengujian Single & Multiple File Upload.
 * Jalankan: php artisan test --filter=UploadFileTest
 */
class UploadFileTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    public function test_user_bisa_upload_foto_profil(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => User::ROLE_PELANGGAN]);

        $this->actingAs($user)->get('/profile')->assertOk();

        $this->actingAs($user)
            ->put('/profile/photo', ['profile_picture' => UploadedFile::fake()->image('foto.jpg')])
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertStringStartsWith('profile_pictures/', $user->profile_picture); // DB: path saja
        Storage::disk('public')->assertExists($user->profile_picture);             // storage: file fisik
    }

    public function test_foto_lama_dihapus_saat_ganti_foto(): void
    {
        Storage::fake('public');
        $user = $this->admin();

        $this->actingAs($user)->put('/profile/photo', ['profile_picture' => UploadedFile::fake()->image('a.jpg')]);
        $lama = $user->fresh()->profile_picture;

        $this->actingAs($user)->put('/profile/photo', ['profile_picture' => UploadedFile::fake()->image('b.jpg')]);

        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($user->fresh()->profile_picture);
    }

    public function test_upload_selain_gambar_ditolak(): void
    {
        Storage::fake('public');
        $user = $this->admin();

        $this->actingAs($user)
            ->put('/profile/photo', ['profile_picture' => UploadedFile::fake()->create('virus.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors('profile_picture');
    }

    public function test_admin_bisa_upload_banyak_gambar_produk(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post('/produk', [
            'nama_produk' => 'Jam Tangan',
            'harga'       => 150000,
            'stok'        => 5,
            'status'      => 'Aktif',
            'gambar'      => [
                UploadedFile::fake()->image('1.jpg'),
                UploadedFile::fake()->image('2.png'),
                UploadedFile::fake()->image('3.jpg'),
            ],
        ])->assertRedirect(route('produk.index'));

        $produk = Produk::with('gambar')->first();
        $this->assertCount(3, $produk->gambar); // 3 baris di tabel produk_gambar
        foreach ($produk->gambar as $g) {
            Storage::disk('public')->assertExists($g->path);
        }

        // tampil di halaman guest & halaman admin
        $this->get('/')->assertOk()->assertSee($produk->gambar->first()->url, false);
        $this->get('/produk')->assertOk();
        $this->get("/produk/{$produk->produk_id}/edit")->assertOk()->assertSee('Gambar Produk Saat Ini (3)', false);
    }

    public function test_hapus_gambar_dan_hapus_produk_membersihkan_storage(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post('/produk', [
            'nama_produk' => 'Jam', 'harga' => 1000, 'stok' => 1, 'status' => 'Aktif',
            'gambar' => [UploadedFile::fake()->image('1.jpg'), UploadedFile::fake()->image('2.jpg')],
        ]);
        $produk = Produk::with('gambar')->first();
        [$g1, $g2] = $produk->gambar->all();

        $this->actingAs($admin)->delete("/produk-gambar/{$g1->gambar_id}");
        Storage::disk('public')->assertMissing($g1->path);
        $this->assertDatabaseMissing('produk_gambar', ['gambar_id' => $g1->gambar_id]);

        $this->actingAs($admin)->delete("/produk/{$produk->produk_id}");
        Storage::disk('public')->assertMissing($g2->path);
        $this->assertDatabaseCount('produk_gambar', 0);
    }
}
