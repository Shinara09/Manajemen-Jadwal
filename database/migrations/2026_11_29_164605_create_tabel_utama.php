<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Setiap tabel dicek dulu: kalau sudah ada (mis. dari import SQL), dilewati.

        if (!Schema::hasTable('kelas')) {
            Schema::create('kelas', function (Blueprint $t) {
                $t->id('id_kelas');
                $t->string('nama_kelas', 50);
                $t->unsignedTinyInteger('tingkat');
                $t->string('jurusan', 50)->nullable();
            });
        }

        if (!Schema::hasTable('ruangan')) {
            Schema::create('ruangan', function (Blueprint $t) {
                $t->id('id_ruangan');
                $t->string('nama_ruangan', 50);
                $t->string('lokasi', 250)->nullable();
            });
        }

        if (!Schema::hasTable('hari')) {
            Schema::create('hari', function (Blueprint $t) {
                $t->id('id_hari');
                $t->string('nama_hari', 20);
            });
        }

        if (!Schema::hasTable('guru')) {
            Schema::create('guru', function (Blueprint $t) {
                $t->id('id_guru');
                $t->string('nama_guru', 50);
                $t->string('nip', 100)->nullable()->unique();
                $t->string('email', 100)->nullable();
                $t->string('no_telepon', 15)->nullable();
            });
        }

        if (!Schema::hasTable('mata_pelajaran')) {
            Schema::create('mata_pelajaran', function (Blueprint $t) {
                $t->id('id_mapel');
                $t->string('kode_mapel', 20)->unique();
                $t->string('nama_mapel', 100);
            });
        }

        if (!Schema::hasTable('jadwal')) {
            Schema::create('jadwal', function (Blueprint $t) {
                $t->id('id_jadwal');
                $t->foreignId('id_guru')->constrained('guru', 'id_guru')->cascadeOnDelete()->cascadeOnUpdate();
                $t->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel')->cascadeOnDelete()->cascadeOnUpdate();
                $t->foreignId('id_kelas')->constrained('kelas', 'id_kelas')->cascadeOnDelete()->cascadeOnUpdate();
                $t->foreignId('id_ruangan')->constrained('ruangan', 'id_ruangan')->cascadeOnDelete()->cascadeOnUpdate();
                $t->foreignId('id_hari')->constrained('hari', 'id_hari')->cascadeOnDelete()->cascadeOnUpdate();
                $t->time('jam_mulai');
                $t->time('jam_selesai');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
        Schema::dropIfExists('mata_pelajaran');
        Schema::dropIfExists('guru');
        Schema::dropIfExists('hari');
        Schema::dropIfExists('ruangan');
        Schema::dropIfExists('kelas');
    }
};
