<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
   public function index(Request $request)
{
    $gurus = Guru::query()
        ->when($request->filled('q'), function ($q) use ($request) {
            $kata = '%' . $request->q . '%';
            $q->where(fn ($w) => $w->where('nama_guru', 'like', $kata)
                ->orWhere('nip', 'like', $kata)
                ->orWhere('email', 'like', $kata));
        })
        ->orderBy('nama_guru')
        ->paginate(10)
        ->withQueryString();

    return view('guru.index', compact('gurus'));
}

    public function create()
    {
        return view('guru.form', ['guru' => null]);
    }

    public function store(Request $request)
    {
        Guru::create($this->validated($request));

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit(Guru $guru)
    {
        return view('guru.form', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $guru->update($this->validated($request, $guru));

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil dihapus.');
    }

    private function validated(Request $request, ?Guru $guru = null): array
    {
        return $request->validate([
            'nama_guru'  => ['required', 'string', 'max:50'],
            'nip'        => ['nullable', 'string', 'max:100', 'regex:/^[0-9]+$/',
                             Rule::unique('guru', 'nip')->ignore($guru?->id_guru, 'id_guru')],
            'email'      => ['nullable', 'email', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:15', 'regex:/^[0-9+\-\s]+$/'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'unique'   => ':attribute sudah terdaftar.',
            'email'    => 'Format email tidak valid.',
            'regex'    => 'Format :attribute tidak valid.',
        ], [
            'nama_guru'  => 'Nama guru',
            'nip'        => 'NIP',
            'email'      => 'Email',
            'no_telepon' => 'No. telepon',
        ]);
    }
}
