<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalContohSeeder extends Seeder
{
    public function run(): void
    {
        // ---- guru, mapel, ruangan tambahan (tidak dobel kalau sudah ada) ----
        DB::table('guru')->insertOrIgnore([
            ['nama_guru' => 'Dewi Lestari',  'nip' => '198803152012012003', 'email' => 'dewi@sekolah.sch.id',   'no_telepon' => '081200000003'],
            ['nama_guru' => 'Ahmad Fauzi',   'nip' => '198507202011011004', 'email' => 'ahmad@sekolah.sch.id',  'no_telepon' => '081200000004'],
            ['nama_guru' => 'Rina Marlina',  'nip' => '199105102016022005', 'email' => 'rina@sekolah.sch.id',   'no_telepon' => '081200000005'],
            ['nama_guru' => 'Hendra Wijaya', 'nip' => '198209082009011006', 'email' => 'hendra@sekolah.sch.id', 'no_telepon' => '081200000006'],
            ['nama_guru' => 'Yoga Pratama',  'nip' => '199302142018011007', 'email' => 'yoga@sekolah.sch.id',   'no_telepon' => '081200000007'],
            ['nama_guru' => 'Andi Prasetyo', 'nip' => '198711232013011008', 'email' => 'andi@sekolah.sch.id',   'no_telepon' => '081200000008'],
            ['nama_guru' => 'Maya Kusuma',   'nip' => '199406182019022009', 'email' => 'maya@sekolah.sch.id',   'no_telepon' => '081200000009'],
        ]);

        DB::table('mata_pelajaran')->insertOrIgnore([
            ['kode_mapel' => 'BIN01', 'nama_mapel' => 'Bahasa Indonesia'],
            ['kode_mapel' => 'BIG01', 'nama_mapel' => 'Bahasa Inggris'],
            ['kode_mapel' => 'PAI01', 'nama_mapel' => 'Pendidikan Agama Islam'],
            ['kode_mapel' => 'PJK01', 'nama_mapel' => 'PJOK'],
            ['kode_mapel' => 'PKN01', 'nama_mapel' => 'PKn'],
            ['kode_mapel' => 'SEJ01', 'nama_mapel' => 'Sejarah Indonesia'],
            ['kode_mapel' => 'BDT01', 'nama_mapel' => 'Basis Data'],
            ['kode_mapel' => 'JKD01', 'nama_mapel' => 'Jaringan Dasar'],
        ]);

        foreach ([
            ['R. 102', 'Gedung A Lantai 1'],
            ['R. 201', 'Gedung A Lantai 2'],
            ['Lab Komputer 2', 'Gedung B Lantai 2'],
            ['Lapangan Olahraga', 'Area Luar Gedung'],
        ] as [$nama, $lokasi]) {
            if (!DB::table('ruangan')->where('nama_ruangan', $nama)->exists()) {
                DB::table('ruangan')->insert(['nama_ruangan' => $nama, 'lokasi' => $lokasi]);
            }
        }

        // ---- jadwal: hanya diisi kalau tabel masih kosong ----
        if (DB::table('jadwal')->count() > 0) {
            return;
        }

        $hari    = DB::table('hari')->pluck('id_hari', 'nama_hari');
        $guruId  = DB::table('guru')->pluck('id_guru', 'nama_guru');
        $mapelId = DB::table('mata_pelajaran')->pluck('id_mapel', 'kode_mapel');
        $kelasId = DB::table('kelas')->pluck('id_kelas', 'nama_kelas');
        $ruangId = DB::table('ruangan')->pluck('id_ruangan', 'nama_ruangan');

        $g = ['budi' => 'Budi Santoso', 'siti' => 'Siti Aminah', 'dewi' => 'Dewi Lestari', 'ahmad' => 'Ahmad Fauzi',
              'rina' => 'Rina Marlina', 'hendra' => 'Hendra Wijaya', 'yoga' => 'Yoga Pratama',
              'andi' => 'Andi Prasetyo', 'maya' => 'Maya Kusuma'];
        $k = ['x' => 'X RPL 1', 'xi' => 'XI RPL 1', 'xii' => 'XII TKJ 1'];
        $r = ['101' => 'R. 101', '102' => 'R. 102', '201' => 'R. 201', 'lab1' => 'Lab Komputer 1',
              'lab2' => 'Lab Komputer 2', 'lap' => 'Lapangan Olahraga'];

        // [mulai, selesai, guru, kode mapel, kelas, ruangan]
        $data = [
            'Senin' => [
                ['07:00','08:30','budi','MTK01','x','101'],
                ['07:00','08:30','dewi','BIN01','xi','102'],
                ['07:00','08:30','rina','PAI01','xii','201'],
                ['08:30','10:00','dewi','BIN01','x','101'],
                ['08:30','10:00','budi','MTK01','xi','102'],
                ['08:30','10:00','ahmad','BIG01','xii','201'],
                ['10:15','11:45','rina','PAI01','x','101'],
                ['10:15','11:45','siti','PBO01','xi','lab1'],
                ['10:15','11:45','maya','JKD01','xii','lab2'],
                ['12:30','14:00','hendra','PJK01','x','lap'],
                ['12:30','14:00','ahmad','BIG01','xi','102'],
                ['12:30','14:00','budi','MTK01','xii','201'],
            ],
            'Selasa' => [
                ['07:00','08:30','ahmad','BIG01','x','101'],
                ['07:00','08:30','rina','PAI01','xi','102'],
                ['07:00','08:30','budi','MTK01','xii','201'],
                ['08:30','10:00','andi','BDT01','x','lab1'],
                ['08:30','10:00','siti','PBO01','xi','lab2'],
                ['08:30','10:00','dewi','BIN01','xii','201'],
                ['10:15','11:45','yoga','PKN01','x','101'],
                ['10:15','11:45','andi','BDT01','xi','lab1'],
                ['10:15','11:45','hendra','PJK01','xii','lap'],
                ['12:30','14:00','budi','MTK01','x','101'],
                ['12:30','14:00','dewi','BIN01','xi','102'],
                ['12:30','14:00','maya','JKD01','xii','lab2'],
            ],
            'Rabu' => [
                ['07:00','08:30','siti','PBO01','x','lab1'],
                ['07:00','08:30','budi','MTK01','xi','102'],
                ['07:00','08:30','ahmad','BIG01','xii','201'],
                ['08:30','10:00','siti','PBO01','x','lab1'],
                ['08:30','10:00','dewi','BIN01','xi','102'],
                ['08:30','10:00','maya','JKD01','xii','lab2'],
                ['10:15','11:45','yoga','SEJ01','x','101'],
                ['10:15','11:45','rina','PAI01','xi','102'],
                ['10:15','11:45','dewi','BIN01','xii','201'],
                ['12:30','14:00','ahmad','BIG01','x','101'],
                ['12:30','14:00','andi','BDT01','xi','lab1'],
                ['12:30','14:00','yoga','SEJ01','xii','201'],
            ],
            'Kamis' => [
                ['07:00','08:30','dewi','BIN01','x','101'],
                ['07:00','08:30','ahmad','BIG01','xi','102'],
                ['07:00','08:30','budi','MTK01','xii','201'],
                ['08:30','10:00','budi','MTK01','x','101'],
                ['08:30','10:00','siti','PBO01','xi','lab1'],
                ['08:30','10:00','rina','PAI01','xii','201'],
                ['10:15','11:45','andi','BDT01','x','lab2'],
                ['10:15','11:45','hendra','PJK01','xi','lap'],
                ['10:15','11:45','yoga','SEJ01','xii','201'],
                ['12:30','14:00','yoga','PKN01','x','101'],
                ['12:30','14:00','andi','BDT01','xi','lab1'],
                ['12:30','14:00','ahmad','BIG01','xii','201'],
            ],
            'Jumat' => [
                ['07:00','08:30','ahmad','BIG01','x','101'],
                ['07:00','08:30','budi','MTK01','xi','102'],
                ['07:00','08:30','maya','JKD01','xii','lab2'],
                ['08:30','10:00','yoga','SEJ01','x','101'],
                ['08:30','10:00','siti','PBO01','xi','lab1'],
                ['08:30','10:00','dewi','BIN01','xii','201'],
                ['10:15','11:15','rina','PAI01','x','101'],
                ['10:15','11:15','yoga','PKN01','xi','102'],
                ['10:15','11:15','hendra','PJK01','xii','lap'],
            ],
            'Sabtu' => [
                ['07:00','08:30','andi','BDT01','x','lab1'],
                ['07:00','08:30','dewi','BIN01','xi','102'],
                ['07:00','08:30','yoga','SEJ01','xii','201'],
                ['08:30','10:00','siti','PBO01','x','lab1'],
                ['08:30','10:00','ahmad','BIG01','xi','102'],
                ['08:30','10:00','budi','MTK01','xii','201'],
            ],
        ];

        foreach ($data as $namaHari => $baris) {
            foreach ($baris as [$mulai, $selesai, $guru, $mapel, $kelas, $ruang]) {
                DB::table('jadwal')->insert([
                    'id_hari'     => $hari[$namaHari],
                    'jam_mulai'   => $mulai,
                    'jam_selesai' => $selesai,
                    'id_guru'     => $guruId[$g[$guru]],
                    'id_mapel'    => $mapelId[$mapel],
                    'id_kelas'    => $kelasId[$k[$kelas]],
                    'id_ruangan'  => $ruangId[$r[$ruang]],
                ]);
            }
        }
    }
}
