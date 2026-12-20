<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pertemuan 13 - SINGLE FILE UPLOAD
 * Satu user hanya punya SATU foto profil, jadi cukup tambah 1 kolom di tabel users.
 * Yang disimpan hanya PATH file (teks), file fisiknya ada di storage/app/public/profile_pictures.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('profile_picture')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profile_picture');
        });
    }
};
