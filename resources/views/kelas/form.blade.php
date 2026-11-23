@extends('layouts.app')

@section('title', $kelas ? 'Ubah Kelas' : 'Tambah Kelas Baru')
@section('parent', 'Data Kelas')
@section('breadcrumb', $kelas ? 'Ubah' : 'Tambah')

@section('content')
  <div class="form-head">
    <a href="{{ route('kelas.index') }}" class="back-btn" title="Kembali">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    </a>
    <div>
      <h1 class="page-title">{{ $kelas ? 'Ubah Data Kelas' : 'Tambah Kelas Baru' }}</h1>
      <p class="page-sub">{{ $kelas ? 'Perbarui data kelas di bawah ini.' : 'Input daftar kelas dan tingkat kejurusan.' }}</p>
    </div>
  </div>

  <form class="form-card" method="POST" action="{{ $kelas ? route('kelas.update', $kelas) : route('kelas.store') }}">
    @csrf
    @if ($kelas) @method('PUT') @endif

    <div class="form-grid">
      <div class="form-field full">
        <label for="nama_kelas">NAMA KELAS</label>
        <input type="text" id="nama_kelas" name="nama_kelas" value="{{ old('nama_kelas', $kelas?->nama_kelas) }}" placeholder="Contoh : 10 IPA 1" class="@error('nama_kelas') invalid @enderror" required>
        @error('nama_kelas') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field">
        <label for="tingkat">TINGKAT</label>
        <select id="tingkat" name="tingkat" class="@error('tingkat') invalid @enderror" required>
          @foreach ([10, 11, 12] as $t)
            <option value="{{ $t }}" @selected(old('tingkat', $kelas?->tingkat ?? 10) == $t)>{{ $t }}</option>
          @endforeach
        </select>
        @error('tingkat') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field">
        <label for="jurusan">JURUSAN</label>
        <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $kelas?->jurusan) }}" placeholder="Contoh : IPA / IPS / Matematika Peminatan" class="@error('jurusan') invalid @enderror">
        @error('jurusan') <span class="field-error">{{ $message }}</span> @enderror
      </div>
    </div>

    <div class="form-actions">
      <a href="{{ route('kelas.index') }}" class="btn-ghost">Batal</a>
      <button type="submit" class="btn-primary">
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
        {{ $kelas ? 'Simpan Perubahan' : 'Simpan Kelas' }}
      </button>
    </div>
  </form>
@endsection
