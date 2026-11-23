@extends('layouts.app')

@section('title', 'Jadwal Mingguan')
@section('parent', 'Manajemen Jadwal')
@section('breadcrumb', 'Mingguan')

@section('content')
  <div class="page-head">
    <div>
      <h1 class="page-title">Jadwal Mingguan</h1>
      <p class="page-sub">Lihat jadwal per kelas atau per guru dalam satu minggu.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('jadwal.index') }}" class="btn-ghost">Tampilan Daftar</a>
      @if ($jadwals->isNotEmpty())
        <button type="button" class="btn-primary" onclick="window.print()">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6"/><rect x="3" y="9" width="18" height="9" rx="2"/><path d="M6 14h12v7H6z"/></svg>
          Cetak
        </button>
      @endif
    </div>
  </div>

  <form class="filter-card" method="GET" action="{{ route('jadwal.mingguan') }}">
    <div class="filter-field">
      <label for="kelas">PILIH KELAS</label>
      <select id="kelas" name="kelas">
        <option value="">Semua kelas</option>
        @foreach ($kelasList as $k)
          <option value="{{ $k->id_kelas }}" @selected($filterKelas == $k->id_kelas)>{{ $k->nama_kelas }}</option>
        @endforeach
      </select>
    </div>

    <div class="filter-field">
      <label for="guru">PILIH GURU</label>
      <select id="guru" name="guru">
        <option value="">Semua guru</option>
        @foreach ($gurus as $g)
          <option value="{{ $g->id_guru }}" @selected($filterGuru == $g->id_guru)>{{ $g->nama_guru }}</option>
        @endforeach
      </select>
    </div>

    <button type="submit" class="btn-primary">Terapkan</button>

    @if ($filterKelas || $filterGuru)
      <a href="{{ route('jadwal.mingguan') }}" class="btn-ghost">Reset</a>
    @endif
  </form>

  @if ($filterKelas || $filterGuru)
    <p class="week-info">
      Menampilkan jadwal
      @if ($filterKelas) kelas <strong>{{ $kelasList->firstWhere('id_kelas', $filterKelas)?->nama_kelas }}</strong> @endif
      @if ($filterGuru) guru <strong>{{ $gurus->firstWhere('id_guru', $filterGuru)?->nama_guru }}</strong> @endif
    </p>
  @endif

  <div class="table-card">
    @if ($jadwals->isEmpty())
      <p class="empty-box">
        {{ ($filterKelas || $filterGuru) ? 'Tidak ada jadwal untuk pilihan ini.' : 'Pilih kelas atau guru untuk melihat jadwal mingguan.' }}
      </p>
    @else
      <div class="table-scroll">
        <table class="week-table">
          <thead>
            <tr>
              <th class="week-time">JAM</th>
              @foreach ($haris as $h)
                <th>{{ strtoupper($h->nama_hari) }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach ($slots as $slot)
              <tr>
                <td class="week-time">{{ $slot }}</td>
                @foreach ($haris as $h)
                  <td>
                    @foreach (($grid[$slot][$h->id_hari] ?? collect()) as $j)
                      <div class="slot">
                        <strong>{{ $j->mapel?->nama_mapel }}</strong>
                        <span class="slot-guru">{{ $j->guru?->nama_guru }}</span>
                        <span class="badge-kelas">{{ $j->kelas?->nama_kelas }}</span>
                        <span class="slot-room">{{ $j->ruangan?->nama_ruangan }}</span>
                      </div>
                    @endforeach
                  </td>
                @endforeach
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
@endsection
