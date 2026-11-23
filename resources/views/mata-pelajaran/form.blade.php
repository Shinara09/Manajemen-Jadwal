@extends('layouts.app')

@section('title', $mapel ? 'Ubah Mata Pelajaran' : 'Tambah Mata Pelajaran')
@section('parent', 'Mata Pelajaran')
@section('breadcrumb', $mapel ? 'Ubah' : 'Tambah')

@section('content')
  <div class="form-head">
    <a href="{{ route('mata-pelajaran.index') }}" class="back-btn" title="Kembali">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    </a>
    <div>
      <h1 class="page-title">{{ $mapel ? 'Ubah Mata Pelajaran' : 'Tambah Mata Pelajaran' }}</h1>
      <p class="page-sub">{{ $mapel ? 'Perbarui data mata pelajaran di bawah ini.' : 'Input data mata pelajaran baru ke dalam sistem' }}</p>
    </div>
  </div>

  <form class="form-card narrow" method="POST" action="{{ $mapel ? route('mata-pelajaran.update', $mapel) : route('mata-pelajaran.store') }}">
    @csrf
    @if ($mapel) @method('PUT') @endif

    <div class="form-grid one">
      <div class="form-field">
        <label for="kode_mapel">KODE MAPEL</label>
        <input type="text" id="kode_mapel" name="kode_mapel" value="{{ old('kode_mapel', $mapel?->kode_mapel) }}" placeholder="Contoh : MP-MAT-01" class="@error('kode_mapel') invalid @enderror" required>
        @error('kode_mapel') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field">
        <label for="nama_mapel">NAMA MATA PELAJARAN</label>
        <input type="text" id="nama_mapel" name="nama_mapel" value="{{ old('nama_mapel', $mapel?->nama_mapel) }}" placeholder="Contoh : Matematika Lanjut" class="@error('nama_mapel') invalid @enderror" required>
        @error('nama_mapel') <span class="field-error">{{ $message }}</span> @enderror
      </div>
    </div>

    <div class="form-actions">
      <a href="{{ route('mata-pelajaran.index') }}" class="btn-ghost">Batal</a>
      <button type="submit" class="btn-primary">
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
        {{ $mapel ? 'Simpan Perubahan' : 'Simpan Mapel' }}
      </button>
    </div>
  </form>
@endsection
