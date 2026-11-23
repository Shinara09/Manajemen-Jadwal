@extends('layouts.app')

@section('title', $guru ? 'Ubah Data Guru' : 'Tambah Data Guru')
@section('parent', 'Data Guru')
@section('breadcrumb', $guru ? 'Ubah' : 'Tambah')

@section('content')
  <div class="form-head">
    <a href="{{ route('guru.index') }}" class="back-btn" title="Kembali">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    </a>
    <div>
      <h1 class="page-title">{{ $guru ? 'Ubah Data Guru' : 'Tambah Data Guru' }}</h1>
      <p class="page-sub">{{ $guru ? 'Perbarui informasi guru di bawah ini.' : 'Isi formulir di bawah ini untuk menambahkan guru baru.' }}</p>
    </div>
  </div>

  <form class="form-card" method="POST" action="{{ $guru ? route('guru.update', $guru) : route('guru.store') }}">
    @csrf
    @if ($guru) @method('PUT') @endif

    <div class="form-grid">
      <div class="form-field">
        <label for="nama_guru">NAMA GURU</label>
        <input type="text" id="nama_guru" name="nama_guru" value="{{ old('nama_guru', $guru?->nama_guru) }}" placeholder="Masukkan Nama Lengkap" class="@error('nama_guru') invalid @enderror" required>
        @error('nama_guru') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field">
        <label for="nip">NIP</label>
        <input type="text" id="nip" name="nip" value="{{ old('nip', $guru?->nip) }}" placeholder="Nomor Induk Pegawai" inputmode="numeric" class="@error('nip') invalid @enderror">
        @error('nip') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field">
        <label for="email">EMAIL</label>
        <input type="email" id="email" name="email" value="{{ old('email', $guru?->email) }}" placeholder="Contoh@sekolah.id" class="@error('email') invalid @enderror">
        @error('email') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field">
        <label for="no_telepon">NO TELEPON</label>
        <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $guru?->no_telepon) }}" placeholder="08xxxxxxxxxx" inputmode="tel" class="@error('no_telepon') invalid @enderror">
        @error('no_telepon') <span class="field-error">{{ $message }}</span> @enderror
      </div>
    </div>

    <div class="form-actions">
      <a href="{{ route('guru.index') }}" class="btn-ghost">Batal</a>
      <button type="submit" class="btn-primary">
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
        {{ $guru ? 'Simpan Perubahan' : 'Simpan Guru' }}
      </button>
    </div>
  </form>
@endsection
