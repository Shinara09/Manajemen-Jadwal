<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Hari;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $jadwals = Jadwal::with(['hari', 'guru', 'mapel', 'kelas', 'ruangan'])
            ->when($request->filled('hari'), fn ($q) => $q->where('id_hari', $request->hari))
            ->when($request->filled('kelas'), fn ($q) => $q->where('id_kelas', $request->kelas))
            ->orderBy('id_hari')
            ->orderBy('jam_mulai')
            ->paginate(15)
            ->withQueryString();

        return view('jadwal.index', [
            'jadwals'     => $jadwals,
            'haris'       => Hari::orderBy('id_hari')->get(),
            'kelasList'   => Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get(),
            'filterHari'  => $request->input('hari'),
            'filterKelas' => $request->input('kelas'),
        ]);
    }

    public function mingguan(Request $request)
{
    $haris     = Hari::orderBy('id_hari')->get();
    $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
    $gurus     = Guru::orderBy('nama_guru')->get();

    $jadwals = collect();

    if ($request->filled('kelas') || $request->filled('guru')) {
        $jadwals = Jadwal::with(['guru', 'mapel', 'kelas', 'ruangan'])
            ->when($request->filled('kelas'), fn ($q) => $q->where('id_kelas', $request->kelas))
            ->when($request->filled('guru'), fn ($q) => $q->where('id_guru', $request->guru))
            ->orderBy('jam_mulai')
            ->get();
    }

    $labelJam = fn ($j) => substr($j->jam_mulai, 0, 5) . ' - ' . substr($j->jam_selesai, 0, 5);

    // baris tabel = slot waktu unik, isi = jadwal per hari
    $slots = $jadwals->map($labelJam)->unique()->sort()->values();
    $grid  = $jadwals->groupBy($labelJam)->map(fn ($items) => $items->groupBy('id_hari'));

    return view('jadwal.mingguan', [
        'haris'       => $haris,
        'kelasList'   => $kelasList,
        'gurus'       => $gurus,
        'jadwals'     => $jadwals,
        'slots'       => $slots,
        'grid'        => $grid,
        'filterKelas' => $request->input('kelas'),
        'filterGuru'  => $request->input('guru'),
    ]);
}

    public function create()
    {
        return view('jadwal.form', ['jadwal' => null] + $this->opsi());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($bentrok = $this->cekBentrok($data)) {
            return back()->withErrors($bentrok)->withInput();
        }

        Jadwal::create($data);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        return view('jadwal.form', ['jadwal' => $jadwal] + $this->opsi());
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $data = $this->validated($request);

        if ($bentrok = $this->cekBentrok($data, $jadwal)) {
            return back()->withErrors($bentrok)->withInput();
        }

        $jadwal->update($data);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    /** Data untuk dropdown di form. */
    private function opsi(): array
    {
        return [
            'haris'     => Hari::orderBy('id_hari')->get(),
            'gurus'     => Guru::orderBy('nama_guru')->get(),
            'mapels'    => MataPelajaran::orderBy('nama_mapel')->get(),
            'kelasList' => Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get(),
            'ruangans'  => Ruangan::orderBy('nama_ruangan')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'id_hari'     => ['required', 'exists:hari,id_hari'],
            'jam_mulai'   => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'id_guru'     => ['required', 'exists:guru,id_guru'],
            'id_mapel'    => ['required', 'exists:mata_pelajaran,id_mapel'],
            'id_kelas'    => ['required', 'exists:kelas,id_kelas'],
            'id_ruangan'  => ['required', 'exists:ruangan,id_ruangan'],
        ], [
            'required'    => ':attribute wajib dipilih.',
            'exists'      => ':attribute tidak valid.',
            'date_format' => 'Format :attribute tidak valid.',
            'after'       => 'Jam selesai harus lebih besar dari jam mulai.',
        ], [
            'id_hari'     => 'Hari',
            'jam_mulai'   => 'Jam mulai',
            'jam_selesai' => 'Jam selesai',
            'id_guru'     => 'Guru',
            'id_mapel'    => 'Mata pelajaran',
            'id_kelas'    => 'Kelas',
            'id_ruangan'  => 'Ruangan',
        ]);
    }

    /**
     * Cek tabrakan jadwal: pada hari yang sama dengan jam yang beririsan,
     * guru / kelas / ruangan tidak boleh dipakai ganda.
     */
    private function cekBentrok(array $data, ?Jadwal $jadwal = null): array
    {
        $irisan = Jadwal::where('id_hari', $data['id_hari'])
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->when($jadwal, fn ($q) => $q->where('id_jadwal', '!=', $jadwal->id_jadwal));

        $pesan = [
            'id_guru'    => 'Guru ini sudah punya jadwal lain di waktu tersebut.',
            'id_kelas'   => 'Kelas ini sudah punya jadwal lain di waktu tersebut.',
            'id_ruangan' => 'Ruangan ini sudah dipakai di waktu tersebut.',
        ];

        $errors = [];
        foreach ($pesan as $kolom => $teks) {
            if ((clone $irisan)->where($kolom, $data[$kolom])->exists()) {
                $errors[$kolom] = $teks;
            }
        }

        return $errors;
    }
}
