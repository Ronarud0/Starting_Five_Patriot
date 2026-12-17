<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom is_active ke profil_bobot
        Schema::table('profil_bobot', function (Blueprint $table) {
            $table->boolean('is_active')->default(false)->after('keterangan');
        });

        // 2. Set Profil Seimbang (id=1) sebagai default aktif
        DB::table('profil_bobot')->where('id_profil', 1)->update(['is_active' => true]);

        // 3. Insert Profil Bebas (id=5)
        DB::table('profil_bobot')->insert([
            'id_profil'   => 5,
            'nama_profil' => 'Profil Bebas',
            'keterangan'  => 'Bobot bebas diisi manual oleh pelatih sesuai kebutuhan.',
            'is_active'   => false,
        ]);
    }

    public function down(): void
    {
        DB::table('profil_bobot')->where('id_profil', 5)->delete();
        DB::table('detail_bobot')->where('id_profil', 5)->delete();

        Schema::table('profil_bobot', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
