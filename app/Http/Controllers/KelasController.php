<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
   public function index(Request $request)
{
    $kelasList = Kelas::query()
        ->when($request->filled('q'), function ($q) use ($request) {
            $kata = '%' . $request->q . '%';
            $q->where(fn ($w) => $w->where('nama_kelas', 'like', $kata)
                ->orWhere('jurusan', 'like', $kata));
        })
        ->orderBy('tingkat')
        ->orderBy('nama_kelas')
        ->paginate(10)
        ->withQueryString();

    return view('kelas.index', compact('kelasList'));
}

    public function create()
    {
        return view('kelas.form', ['kelas' => null]);
    }

    public function store(Request $request)
    {
        Kelas::create($this->validated($request));

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas)
    {
        return view('kelas.form', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $kelas->update($this->validated($request));

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_kelas' => ['required', 'string', 'max:50'],
            'tingkat'    => ['required', 'integer', 'in:10,11,12'],
            'jurusan'    => ['nullable', 'string', 'max:50'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'in'       => ':attribute tidak valid.',
            'integer'  => ':attribute tidak valid.',
        ], [
            'nama_kelas' => 'Nama kelas',
            'tingkat'    => 'Tingkat',
            'jurusan'    => 'Jurusan',
        ]);
    }
}
