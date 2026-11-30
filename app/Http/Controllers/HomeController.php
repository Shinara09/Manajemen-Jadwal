<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Hari;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Ruangan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $sekarang  = Carbon::now('Asia/Jakarta')->locale('id');
        $haris     = Hari::orderBy('id_hari')->get();
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $relasi    = ['guru', 'mapel', 'kelas', 'ruangan'];

        // hari ini (null kalau hari Minggu / tidak ada di tabel hari)
        $hariIni = $haris->firstWhere('nama_hari', ucfirst($sekarang->isoFormat('dddd')));

        // pelajaran yang sedang berlangsung & yang akan datang (hari ini)
        $berlangsung = collect();
        $berikutnya  = collect();

        if ($hariIni) {
            $jam = $sekarang->format('H:i:s');

            $jadwalHariIni = Jadwal::with($relasi)
                ->where('id_hari', $hariIni->id_hari)
                ->orderBy('jam_mulai')
                ->get();

            $berlangsung = $jadwalHariIni
                ->filter(fn ($j) => $j->jam_mulai <= $jam && $j->jam_selesai > $jam)
                ->values();

            $berikutnya = $jadwalHariIni
                ->filter(fn ($j) => $j->jam_mulai > $jam)
                ->values();
        }

        // hari yang dipilih di daftar jadwal (default: hari ini, atau hari pertama)
        $hariAktif = $haris->firstWhere('id_hari', (int) $request->input('hari'))
            ?? $hariIni
            ?? $haris->first();

        $filterKelas = $request->filled('kelas') ? (int) $request->kelas : null;

        $jadwals = $hariAktif
            ? Jadwal::with($relasi)
                ->where('id_hari', $hariAktif->id_hari)
                ->when($filterKelas, fn ($q) => $q->where('id_kelas', $filterKelas))
                ->orderBy('jam_mulai')
                ->orderBy('id_kelas')
                ->get()
            : collect();

        return view('home', [
            'tanggal'      => $sekarang->isoFormat('dddd, D MMMM YYYY'),
            'haris'        => $haris,
            'hariIni'      => $hariIni,
            'hariAktif'    => $hariAktif,
            'kelasList'    => $kelasList,
            'filterKelas'  => $filterKelas,
            'jadwals'      => $jadwals,
            'berlangsung'  => $berlangsung,
            'berikutnya'   => $berikutnya,
            'totalGuru'    => Guru::count(),
            'totalMapel'   => MataPelajaran::count(),
            'totalKelas'   => $kelasList->count(),
            'totalRuangan' => Ruangan::count(),
            'jadwalAktif'  => Jadwal::count(),
        ]);
    }
}
