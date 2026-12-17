<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── users ────────────────────────────────────────────────────────────
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('username', 50)->unique();
            $table->string('nama', 100);
            $table->string('password_hash');
            $table->string('role', 20); // 'manager' | 'pelatih'
            $table->timestamps();
        });

        // ── pemain ───────────────────────────────────────────────────────────
        Schema::create('pemain', function (Blueprint $table) {
            $table->increments('id_pemain');
            $table->string('nama', 100);
            $table->string('posisi', 50);
            $table->tinyInteger('nomor_punggung')->unsigned();
            $table->string('status', 20)->default('aktif'); // aktif|cedera|nonaktif
            $table->timestamps();
        });

        // ── pertandingan ─────────────────────────────────────────────────────
        Schema::create('pertandingan', function (Blueprint $table) {
            $table->increments('id_pertandingan');
            $table->date('tanggal');
            $table->string('lawan', 100);
            $table->string('jenis', 20); // sparring|resmi
            $table->timestamp('created_at')->nullable();
        });

        // ── statistik_pertandingan ───────────────────────────────────────────
        Schema::create('statistik_pertandingan', function (Blueprint $table) {
            $table->increments('id_statistik');
            $table->unsignedInteger('id_pemain');
            $table->unsignedInteger('id_pertandingan');
            $table->unsignedInteger('id_user');
            $table->integer('poin')->default(0);
            $table->integer('rebound')->default(0);
            $table->integer('assist')->default(0);
            $table->integer('turnover')->default(0);
            $table->decimal('menit_bermain', 5, 2)->default(0);
            $table->timestamp('created_at')->nullable();

            $table->foreign('id_pemain')->references('id_pemain')->on('pemain')->onDelete('cascade');
            $table->foreign('id_pertandingan')->references('id_pertandingan')->on('pertandingan')->onDelete('cascade');
        });

        // ── kriteria ─────────────────────────────────────────────────────────
        Schema::create('kriteria', function (Blueprint $table) {
            $table->increments('id_kriteria');
            $table->string('kode', 10);
            $table->string('nama_kriteria', 100);
            $table->string('jenis_atribut', 20); // benefit|cost
        });

        // ── profil_bobot ─────────────────────────────────────────────────────
        Schema::create('profil_bobot', function (Blueprint $table) {
            $table->increments('id_profil');
            $table->string('nama_profil', 100);
            $table->text('keterangan')->nullable();
        });

        // ── detail_bobot ─────────────────────────────────────────────────────
        Schema::create('detail_bobot', function (Blueprint $table) {
            $table->unsignedInteger('id_profil');
            $table->unsignedInteger('id_kriteria');
            $table->decimal('nilai_bobot', 5, 4)->default(0);
            $table->primary(['id_profil', 'id_kriteria']);
        });

        // ── penilaian_pemain ─────────────────────────────────────────────────
        Schema::create('penilaian_pemain', function (Blueprint $table) {
            $table->increments('id_penilaian');
            $table->unsignedInteger('id_pemain');
            $table->unsignedInteger('id_user');
            $table->string('periode', 7); // YYYY-MM
            $table->tinyInteger('skor_kondisi_fisik'); // 1-5
            $table->tinyInteger('skor_kedisiplinan');  // 1-5
            $table->timestamp('created_at')->nullable();
            $table->unique(['id_pemain', 'periode']);
        });

        // ── hasil_saw ────────────────────────────────────────────────────────
        Schema::create('hasil_saw', function (Blueprint $table) {
            $table->increments('id_hasil');
            $table->unsignedInteger('id_pemain');
            $table->unsignedInteger('id_profil');
            $table->unsignedInteger('id_user');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->decimal('skor_akhir', 10, 6)->default(0);
            $table->integer('peringkat')->default(0);
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_saw');
        Schema::dropIfExists('penilaian_pemain');
        Schema::dropIfExists('detail_bobot');
        Schema::dropIfExists('profil_bobot');
        Schema::dropIfExists('kriteria');
        Schema::dropIfExists('statistik_pertandingan');
        Schema::dropIfExists('pertandingan');
        Schema::dropIfExists('pemain');
        Schema::dropIfExists('users');
    }
};