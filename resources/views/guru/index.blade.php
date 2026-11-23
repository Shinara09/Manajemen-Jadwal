@extends('layouts.app')

@use('Illuminate\Support\Str')

@section('title', 'Data Guru')
@section('breadcrumb', 'Data Guru')

@section('content')
  <div class="page-head">
    <div>
      <h1 class="page-title">Data Guru</h1>
      <p class="page-sub">Kelola informasi tenaga pendidik.</p>
    </div>
    <a href="{{ route('guru.create') }}" class="btn-primary">
      <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
      Tambah Guru
    </a>
  </div>

  {{-- NEW 1: kotak pencarian --}}
  @include('partials.search', ['placeholder' => 'Cari nama, NIP, atau email...'])

  <div class="table-card">
    <div class="table-scroll">
      <table class="data-table">
        <thead>
          <tr>
            <th>NAMA GURU</th>
            <th>NIP</th>
            <th>EMAIL</th>
            <th>NO. TELEPON</th>
            <th class="col-aksi">AKSI</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($gurus as $guru)
            <tr>
              <td>
                <div class="person">
                  <span class="mini-avatar">{{ Str::of($guru->nama_guru)->explode(' ')->take(2)->map(fn ($w) => Str::upper(Str::substr($w, 0, 1)))->implode('') }}</span>
                  <span>{{ $guru->nama_guru }}</span>
                </div>
              </td>
              <td>{{ $guru->nip ?: '-' }}</td>
              <td>{{ $guru->email ?: '-' }}</td>
              <td>{{ $guru->no_telepon ?: '-' }}</td>
              <td class="col-aksi">
                <div class="actions">
                  <a href="{{ route('guru.edit', $guru) }}" class="act-btn act-edit" title="Ubah">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                  </a>
                  <form action="{{ route('guru.destroy', $guru) }}" method="POST"
                        data-msg="Hapus {{ $guru->nama_guru }}? Jadwal yang memakai guru ini juga akan ikut terhapus."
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
            <tr><td colspan="5" class="empty">{{ request('q') ? 'Tidak ada guru yang cocok dengan pencarian.' : 'Belum ada data guru.' }}</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- NEW 2: tombol halaman --}}
  {{ $gurus->links('pagination.custom') }}
@endsection
