@extends('layouts.app')

@section('title', 'Mata Pelajaran')
@section('breadcrumb', 'Mata Pelajaran')

@section('content')
  <div class="page-head">
    <div>
      <h1 class="page-title">Mata Pelajaran</h1>
      <p class="page-sub">Kelola daftar kurikulum mata pelajaran.</p>
    </div>
    <a href="{{ route('mata-pelajaran.create') }}" class="btn-primary">
      <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
      Tambah Mapel
    </a>
  </div>

  @include('partials.search', ['placeholder' => 'Cari kode atau nama mapel...'])

  <div class="table-card">
    <div class="table-scroll">
      <table class="data-table">
        <thead>
          <tr>
            <th>KODE MAPEL</th>
            <th>NAMA MATA PELAJARAN</th>
            <th class="col-aksi">AKSI</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($mapels as $mapel)
            <tr>
              <td class="muted">{{ $mapel->kode_mapel }}</td>
              <td>{{ $mapel->nama_mapel }}</td>
              <td class="col-aksi">
                <div class="actions">
                  <a href="{{ route('mata-pelajaran.edit', $mapel) }}" class="act-btn act-edit" title="Ubah">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                  </a>
                  <form action="{{ route('mata-pelajaran.destroy', $mapel) }}" method="POST"
                        data-msg="Hapus mata pelajaran {{ $mapel->nama_mapel }}? Jadwal yang memakai mapel ini juga akan ikut terhapus."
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
            <tr><td colspan="3" class="empty">{{ request('q') ? 'Tidak ada mata pelajaran yang cocok dengan pencarian.' : 'Belum ada data mata pelajaran.' }}</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{ $mapels->links('pagination.custom') }}
@endsection
