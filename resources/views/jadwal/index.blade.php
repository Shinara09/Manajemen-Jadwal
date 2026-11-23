@extends('layouts.app')

@section('title', 'Manajemen Jadwal')
@section('breadcrumb', 'Manajemen Jadwal')

@section('content')
    <div class="page-head">
    <div>
      <h1 class="page-title">Manajemen Jadwal</h1>
      <p class="page-sub">Atur dan pantau jadwal pelajaran</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('jadwal.mingguan') }}" class="btn-ghost">Tampilan Mingguan</a>
      <a href="{{ route('jadwal.create') }}" class="btn-primary">
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        Buat Jadwal
      </a>
    </div>
  </div>

  {{-- filter --}}
  <form class="filter-card" method="GET" action="{{ route('jadwal.index') }}">
    <div class="filter-field">
      <label for="hari">
        <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h18l-7 9v6l-4 2v-8z"/></svg>
        FILTER HARI
      </label>
      <select id="hari" name="hari">
        <option value="">Semua hari</option>
        @foreach ($haris as $h)
          <option value="{{ $h->id_hari }}" @selected($filterHari == $h->id_hari)>{{ $h->nama_hari }}</option>
        @endforeach
      </select>
    </div>

    <div class="filter-field">
      <label for="kelas">
        <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 10v10"/></svg>
        FILTER KELAS
      </label>
      <select id="kelas" name="kelas">
        <option value="">Semua kelas</option>
        @foreach ($kelasList as $k)
          <option value="{{ $k->id_kelas }}" @selected($filterKelas == $k->id_kelas)>{{ $k->nama_kelas }}</option>
        @endforeach
      </select>
    </div>

    <button type="submit" class="btn-primary">
      <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-11 11"/><path d="M22 2 15 22l-4-9-9-4z"/></svg>
      Terapkan
    </button>

    @if ($filterHari || $filterKelas)
      <a href="{{ route('jadwal.index') }}" class="btn-ghost">Reset</a>
    @endif
  </form>

  <div class="table-card">
    <div class="table-scroll">
      <table class="data-table" style="min-width: 760px">
        <thead>
          <tr>
            <th>HARI &amp; WAKTU</th>
            <th>MATA PELAJARAN</th>
            <th>GURU</th>
            <th>KELAS &amp; RUANG</th>
            <th class="col-aksi">AKSI</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($jadwals as $jadwal)
            <tr>
              <td>
                <div class="day">{{ $jadwal->hari?->nama_hari }}</div>
                <div class="time">
                  <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                  {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
                </div>
              </td>
              <td>{{ $jadwal->mapel?->nama_mapel }}</td>
              <td>{{ $jadwal->guru?->nama_guru }}</td>
              <td>
                <span class="badge-kelas">{{ $jadwal->kelas?->nama_kelas }}</span>
                <div class="room">
                  <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>
                  {{ $jadwal->ruangan?->nama_ruangan }}
                </div>
              </td>
              <td class="col-aksi">
                <div class="actions">
                  <a href="{{ route('jadwal.edit', $jadwal) }}" class="act-btn act-edit" title="Ubah">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                  </a>
                  <form action="{{ route('jadwal.destroy', $jadwal) }}" method="POST"
                        data-msg="Hapus jadwal {{ $jadwal->mapel?->nama_mapel }} untuk kelas {{ $jadwal->kelas?->nama_kelas }}?"
                        onsubmit="return confirm(this.dataset.msg)">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="act-btn act-del" title="Hapus">
                      <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M6 6l1 14h10l1-14"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="empty">Belum ada jadwal{{ ($filterHari || $filterKelas) ? ' untuk filter ini' : '' }}.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
    {{ $jadwals->links('pagination.custom') }}
@endsection
