<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('profil.edit');
    }

    public function update(Request $request)
    {
        $admin = $request->user();

        $data = $request->validate([
            'nama'     => ['nullable', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50',
                           Rule::unique('admin', 'username')->ignore($admin->id_admin, 'id_admin')],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'unique'   => ':attribute sudah dipakai.',
        ], [
            'nama'     => 'Nama lengkap',
            'username' => 'Username',
        ]);

        $admin->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password'      => ['required', 'string', 'min:8', 'confirmed', 'different:password_lama'],
        ], [
            'required'         => ':attribute wajib diisi.',
            'min'              => ':attribute minimal :min karakter.',
            'confirmed'        => 'Konfirmasi password tidak cocok.',
            'current_password' => 'Password lama salah.',
            'different'        => 'Password baru harus berbeda dari password lama.',
        ], [
            'password_lama' => 'Password lama',
            'password'      => 'Password baru',
        ]);

        // otomatis di-hash oleh cast 'hashed' di model Admin
        $request->user()->update(['password' => $request->password]);

        return back()->with('success', 'Password berhasil diganti.');
    }
}
