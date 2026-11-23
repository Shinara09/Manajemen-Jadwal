<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index(Request $request)
{
    $ruangans = Ruangan::query()
        ->when($request->filled('q'), function ($q) use ($request) {
            $kata = '%' . $request->q . '%';
            $q->where(fn ($w) => $w->where('nama_ruangan', 'like', $kata)
                ->orWhere('lokasi', 'like', $kata));
        })
        ->orderBy('nama_ruangan')
        ->paginate(10)
        ->withQueryString();

    return view('ruangan.index', compact('ruangans'));
}

    public function create()
    {
        return view('ruangan.form', ['ruangan' => null]);
    }

    public function store(Request $request)
    {
        Ruangan::create($this->validated($request));

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Ruangan $ruangan)
    {
        return view('ruangan.form', compact('ruangan'));
    }

    public function update(Request $request, Ruangan $ruangan)
    {
        $ruangan->update($this->validated($request));

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan)
    {
        $ruangan->delete();

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_ruangan' => ['required', 'string', 'max:50'],
            'lokasi'       => ['nullable', 'string', 'max:250'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
        ], [
            'nama_ruangan' => 'Nama ruangan',
            'lokasi'       => 'Lokasi',
        ]);
    }
}
