<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
   public function index(Request $request)
{
    $mapels = MataPelajaran::query()
        ->when($request->filled('q'), function ($q) use ($request) {
            $kata = '%' . $request->q . '%';
            $q->where(fn ($w) => $w->where('kode_mapel', 'like', $kata)
                ->orWhere('nama_mapel', 'like', $kata));
        })
        ->orderBy('kode_mapel')
        ->paginate(10)
        ->withQueryString();

    return view('mata-pelajaran.index', compact('mapels'));
}

    public function create()
    {
        return view('mata-pelajaran.form', ['mapel' => null]);
    }

    public function store(Request $request)
    {
        MataPelajaran::create($this->validated($request));

        return redirect()->route('mata-pelajaran.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mapel)
    {
        return view('mata-pelajaran.form', compact('mapel'));
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $mapel->update($this->validated($request, $mapel));

        return redirect()->route('mata-pelajaran.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mapel)
    {
        $mapel->delete();

        return redirect()->route('mata-pelajaran.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    private function validated(Request $request, ?MataPelajaran $mapel = null): array
    {
        return $request->validate([
            'kode_mapel' => ['required', 'string', 'max:20',
                             Rule::unique('mata_pelajaran', 'kode_mapel')->ignore($mapel?->id_mapel, 'id_mapel')],
            'nama_mapel' => ['required', 'string', 'max:100'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'unique'   => ':attribute sudah dipakai.',
        ], [
            'kode_mapel' => 'Kode mapel',
            'nama_mapel' => 'Nama mata pelajaran',
        ]);
    }
}
