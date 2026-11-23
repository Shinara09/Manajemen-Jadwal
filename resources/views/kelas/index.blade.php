@extends('layouts.app')

@section('title', 'Data Kelas')
@section('breadcrumb', 'Data Kelas')

@section('content')
  <div class="page-head">
    <div>
      <h1 class="page-title">Data Kelas</h1>
      <p class="page-sub">Daftar kelas dan tingkat kejurusan.</p>
    </div>
    <a href="{{ route('kelas.create') }}" class="btn-primary">
      <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
      Tambah Kelas
    </a>
  </div>

  @include('partials.search', ['placeholder' => 'Cari nama kelas atau jurusan...'])

  <div class="table-card">
    <div class="table-scroll">
      <table class="data-table">
        <thead>
          <tr>
            <th>NAMA KELAS</th>
            <th>TINGKAT</th>
            <th>JURUSAN</th>
            <th class="col-aksi">AKSI</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($kelasList as $kelas)
            <tr>
              <td>{{ $kelas->nama_kelas }}</td>
              <td>Tingkat {{ $kelas->tingkat }}</td>
              <td>{{ $kelas->jurusan ?: '-' }}</td>
              <td class="col-aksi">
                <div class="actions">
                  <a href="{{ route('kelas.edit', $kelas) }}" class="act-btn act-edit" title="Ubah">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                  </a>
                  <form action="{{ route('kelas.destroy', $kelas) }}" method="POST"
                        data-msg="Hapus kelas {{ $kelas->nama_kelas }}? Jadwal kelas ini juga akan ikut terhapus."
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
            <tr><td colspan="4" class="empty">{{ request('q') ? 'Tidak ada kelas yang cocok dengan pencarian.' : 'Belum ada data kelas.' }}</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{ $kelasList->links('pagination.custom') }}
@endsection
