<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        // Hari: wajib ada (dipakai dropdown jadwal)
        if (DB::table('hari')->count() === 0) {
            DB::table('hari')->insert([
                ['nama_hari' => 'Senin'],
                ['nama_hari' => 'Selasa'],
                ['nama_hari' => 'Rabu'],
                ['nama_hari' => 'Kamis'],
                ['nama_hari' => 'Jumat'],
                ['nama_hari' => 'Sabtu'],
            ]);
        }

        // Data contoh: hanya diisi kalau tabelnya masih kosong
        if (DB::table('kelas')->count() === 0) {
            DB::table('kelas')->insert([
                ['nama_kelas' => 'X RPL 1',   'tingkat' => 10, 'jurusan' => 'Rekayasa Perangkat Lunak'],
                ['nama_kelas' => 'XI RPL 1',  'tingkat' => 11, 'jurusan' => 'Rekayasa Perangkat Lunak'],
                ['nama_kelas' => 'XII TKJ 1', 'tingkat' => 12, 'jurusan' => 'Teknik Komputer Jaringan'],
            ]);
        }

        if (DB::table('ruangan')->count() === 0) {
            DB::table('ruangan')->insert([
                ['nama_ruangan' => 'R. 101',         'lokasi' => 'Gedung A Lantai 1'],
                ['nama_ruangan' => 'Lab Komputer 1', 'lokasi' => 'Gedung B Lantai 2'],
            ]);
        }

        if (DB::table('guru')->count() === 0) {
            DB::table('guru')->insert([
                ['nama_guru' => 'Budi Santoso', 'nip' => '198501012010011001', 'email' => 'budi@sekolah.sch.id', 'no_telepon' => '081234567890'],
                ['nama_guru' => 'Siti Aminah',  'nip' => '199002022015022002', 'email' => 'siti@sekolah.sch.id', 'no_telepon' => '081298765432'],
            ]);
        }

        if (DB::table('mata_pelajaran')->count() === 0) {
            DB::table('mata_pelajaran')->insert([
                ['kode_mapel' => 'MTK01', 'nama_mapel' => 'Matematika'],
                ['kode_mapel' => 'PBO01', 'nama_mapel' => 'Pemrograman Berorientasi Objek'],
            ]);
        }
    }
}
