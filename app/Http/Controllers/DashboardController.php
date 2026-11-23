<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Ruangan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalGuru'    => Guru::count(),
            'totalMapel'   => MataPelajaran::count(),
            'totalKelas'   => Kelas::count(),
            'totalRuangan' => Ruangan::count(),
            'jadwalAktif'  => Jadwal::count(),
        ]);
    }
}
