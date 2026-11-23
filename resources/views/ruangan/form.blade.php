@extends('layouts.app')

@section('title', $ruangan ? 'Ubah Ruangan' : 'Tambah Ruangan Baru')
@section('parent', 'Data Ruangan')
@section('breadcrumb', $ruangan ? 'Ubah' : 'Tambah')

@section('content')
  <div class="form-head">
    <a href="{{ route('ruangan.index') }}" class="back-btn" title="Kembali">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    </a>
    <div>
      <h1 class="page-title">{{ $ruangan ? 'Ubah Data Ruangan' : 'Tambah Ruangan Baru' }}</h1>
      <p class="page-sub">{{ $ruangan ? 'Perbarui data ruangan di bawah ini.' : 'Input data Ruangan baru ke dalam sistem' }}</p>
    </div>
  </div>

  <form class="form-card narrow" method="POST" action="{{ $ruangan ? route('ruangan.update', $ruangan) : route('ruangan.store') }}">
    @csrf
    @if ($ruangan) @method('PUT') @endif

    <div class="form-grid one">
      <div class="form-field">
        <label for="nama_ruangan">NAMA RUANGAN</label>
        <input type="text" id="nama_ruangan" name="nama_ruangan" value="{{ old('nama_ruangan', $ruangan?->nama_ruangan) }}" placeholder="Contoh : Ruang 201" class="@error('nama_ruangan') invalid @enderror" required>
        @error('nama_ruangan') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field">
        <label for="lokasi">LOKASI / DETAIL GEDUNG</label>
        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $ruangan?->lokasi) }}" placeholder="Contoh : Gedung Timur, Lantai 2" class="@error('lokasi') invalid @enderror">
        @error('lokasi') <span class="field-error">{{ $message }}</span> @enderror
      </div>
    </div>

    <div class="form-actions">
      <a href="{{ route('ruangan.index') }}" class="btn-ghost">Batal</a>
      <button type="submit" class="btn-primary">
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
        {{ $ruangan ? 'Simpan Perubahan' : 'Simpan Ruangan' }}
      </button>
    </div>
  </form>
@endsection
