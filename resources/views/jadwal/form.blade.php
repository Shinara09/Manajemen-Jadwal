@extends('layouts.app')

@section('title', $jadwal ? 'Ubah Jadwal' : 'Buat Jadwal Baru')
@section('parent', 'Manajemen Jadwal')
@section('breadcrumb', $jadwal ? 'Ubah' : 'Tambah')

@section('content')
  <div class="form-head">
    <a href="{{ route('jadwal.index') }}" class="back-btn" title="Kembali">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    </a>
    <div>
      <h1 class="page-title">{{ $jadwal ? 'Ubah Jadwal' : 'Buat Jadwal Baru' }}</h1>
      <p class="page-sub">Pilih kombinasi guru, mata pelajaran, kelas, dan ruangan.</p>
    </div>
  </div>

  <form class="form-card wide" method="POST" action="{{ $jadwal ? route('jadwal.update', $jadwal) : route('jadwal.store') }}">
    @csrf
    @if ($jadwal) @method('PUT') @endif

    <div class="form-grid six">
      <div class="form-field span-2">
        <label for="id_hari">PILIH HARI</label>
        <select id="id_hari" name="id_hari" class="@error('id_hari') invalid @enderror" required>
          <option value="">-- Pilih Hari --</option>
          @foreach ($haris as $h)
            <option value="{{ $h->id_hari }}" @selected(old('id_hari', $jadwal?->id_hari) == $h->id_hari)>{{ $h->nama_hari }}</option>
          @endforeach
        </select>
        @error('id_hari') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field span-2">
        <label for="jam_mulai">JAM MULAI</label>
        <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', $jadwal ? substr($jadwal->jam_mulai, 0, 5) : null) }}" class="@error('jam_mulai') invalid @enderror" required>
        @error('jam_mulai') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field span-2">
        <label for="jam_selesai">JAM SELESAI</label>
        <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', $jadwal ? substr($jadwal->jam_selesai, 0, 5) : null) }}" class="@error('jam_selesai') invalid @enderror" required>
        @error('jam_selesai') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field span-3">
        <label for="id_guru">PILIH GURU</label>
        <select id="id_guru" name="id_guru" class="@error('id_guru') invalid @enderror" required>
          <option value="">-- Pilih Guru --</option>
          @foreach ($gurus as $g)
            <option value="{{ $g->id_guru }}" @selected(old('id_guru', $jadwal?->id_guru) == $g->id_guru)>{{ $g->nama_guru }}</option>
          @endforeach
        </select>
        @error('id_guru') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field span-3">
        <label for="id_mapel">PILIH MATA PELAJARAN</label>
        <select id="id_mapel" name="id_mapel" class="@error('id_mapel') invalid @enderror" required>
          <option value="">-- Pilih Mata Pelajaran --</option>
          @foreach ($mapels as $m)
            <option value="{{ $m->id_mapel }}" @selected(old('id_mapel', $jadwal?->id_mapel) == $m->id_mapel)>{{ $m->nama_mapel }}</option>
          @endforeach
        </select>
        @error('id_mapel') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field span-3">
        <label for="id_kelas">PILIH KELAS</label>
        <select id="id_kelas" name="id_kelas" class="@error('id_kelas') invalid @enderror" required>
          <option value="">-- Pilih Kelas --</option>
          @foreach ($kelasList as $k)
            <option value="{{ $k->id_kelas }}" @selected(old('id_kelas', $jadwal?->id_kelas) == $k->id_kelas)>{{ $k->nama_kelas }}</option>
          @endforeach
        </select>
        @error('id_kelas') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field span-3">
        <label for="id_ruangan">PILIH RUANGAN</label>
        <select id="id_ruangan" name="id_ruangan" class="@error('id_ruangan') invalid @enderror" required>
          <option value="">-- Pilih Ruangan --</option>
          @foreach ($ruangans as $r)
            <option value="{{ $r->id_ruangan }}" @selected(old('id_ruangan', $jadwal?->id_ruangan) == $r->id_ruangan)>{{ $r->nama_ruangan }}</option>
          @endforeach
        </select>
        @error('id_ruangan') <span class="field-error">{{ $message }}</span> @enderror
      </div>
    </div>

    <div class="form-actions">
      <a href="{{ route('jadwal.index') }}" class="btn-ghost">Batal</a>
      <button type="submit" class="btn-primary">
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
        {{ $jadwal ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
      </button>
    </div>
  </form>
@endsection
