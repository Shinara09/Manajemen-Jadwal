@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<h1 class="page-title">Selamat Datang, {{ auth()->user()->nama_tampil }}!</h1>
  <p class="page-sub">Berikut adalah ringkasan data akademik hari ini.</p>

  <div class="stats">

    <div class="stat-card">
      <span class="stat-label">Total Guru</span>
      <span class="stat-badge"><svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="1.5"/><path d="M8 20h8M12 16v4"/></svg></span>
      <span class="stat-value">{{ $totalGuru }}</span>
    </div>

    <div class="stat-card">
      <span class="stat-label">Mata Pelajaran</span>
      <span class="stat-badge"><svg viewBox="0 0 24 24" width="12" height="12" fill="#fff"><path d="M5 4a2 2 0 0 1 2-2h12v16H7a2 2 0 0 0-2 2z"/><path d="M5 20a2 2 0 0 0 2 2h12v-2" fill="none" stroke="#fff" stroke-width="2"/></svg></span>
      <span class="stat-value">{{ $totalMapel }}</span>
    </div>

    <div class="stat-card">
      <span class="stat-label">Total Kelas</span>
      <span class="stat-badge"><svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 10v10"/></svg></span>
      <span class="stat-value">{{ $totalKelas }}</span>
    </div>

    <div class="stat-card">
      <span class="stat-label">Total Ruangan</span>
      <span class="stat-badge"><svg viewBox="0 0 24 24" width="12" height="12" fill="#fff"><path d="M5 3h9v18H5zM16 8h4v13h-4z"/></svg></span>
      <span class="stat-value">{{ $totalRuangan }}</span>
    </div>

    <div class="stat-card">
      <span class="stat-label">Jadwal Aktif</span>
      <span class="stat-badge"><svg viewBox="0 0 24 24" width="12" height="12" fill="#fff"><path d="M6 3h12a1 1 0 0 1 1 1v17H5V4a1 1 0 0 1 1-1z"/><path d="M8.5 8h7M8.5 12h7" stroke="#00b383" stroke-width="1.8" stroke-linecap="round"/></svg></span>
      <span class="stat-value">{{ $jadwalAktif }}</span>
    </div>

  </div>
@endsection
