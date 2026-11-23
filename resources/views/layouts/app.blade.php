<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Dashboard') - AlurSkonsa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
@php($namaUser = auth()->user()->nama_tampil)

<div class="app">

  {{-- ============ SIDEBAR ============ --}}
  <aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="logo">
      <span class="logo-icon">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H7a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/><rect x="9" y="2.5" width="6" height="3" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
      </span>
      <span class="logo-text">Alur<b>Skonsa</b></span>
    </a>

    <nav class="menu">
      <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><rect x="3" y="3" width="8" height="10" rx="1.5"/><rect x="13" y="3" width="8" height="6" rx="1.5"/><rect x="13" y="11" width="8" height="10" rx="1.5"/><rect x="3" y="15" width="8" height="6" rx="1.5"/></svg>
        <span>Dashboard</span>
      </a>

      <p class="menu-label">DATA MASTER</p>

      <a href="{{ route('guru.index') }}" class="menu-item {{ request()->routeIs('guru.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.5-3.5 3-5.5 6.5-5.5s6 2 6.5 5.5"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18.5 14.8c1.7.7 2.8 2.4 3 5.2"/></svg>
        <span>Data Guru</span>
      </a>
      <a href="{{ route('mata-pelajaran.index') }}" class="menu-item {{ request()->routeIs('mata-pelajaran.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 19V5"/><path d="M9 8h6"/></svg>
        <span>Mata Pelajaran</span>
      </a>
      <a href="{{ route('kelas.index') }}" class="menu-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 10v10"/></svg>
        <span>Data Kelas</span>
      </a>
      <a href="{{ route('ruangan.index') }}" class="menu-item {{ request()->routeIs('ruangan.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M4 3h9v18H4zM15 8h5v13h-5z"/><path d="M7 7h3M7 11h3M7 15h3" stroke="#fff" stroke-width="1.6"/></svg>
        <span>Data Ruangan</span>
      </a>

      <p class="menu-label">OPERASIONAL</p>

      <a href="{{ route('jadwal.index') }}" class="menu-item {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M6 3h12a1 1 0 0 1 1 1v17H5V4a1 1 0 0 1 1-1z"/><path d="M8.5 8h7M8.5 12h7M8.5 16h4" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/></svg>
        <span>Manajemen Jadwal</span>
      </a>
    </nav>
  </aside>
  <div class="backdrop" id="backdrop"></div>

  {{-- ============ KONTEN UTAMA ============ --}}
  <div class="main">

    <header class="topbar">
      <button class="burger" id="burger" aria-label="Buka menu">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>

      <div class="breadcrumb">
        <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M12 3 2 12h3v8h5v-5h4v5h5v-8h3z"/></svg>
        <span>Overview</span>
        @hasSection('parent')
          <span class="sep">/</span>
          <span>@yield('parent')</span>
        @endif
        <span class="sep">&gt;</span>
        <strong>@yield('breadcrumb', 'Dashboard')</strong>
      </div>

      <button class="profile-btn" id="openProfile" type="button">
        <span class="profile-text">
          <span class="profile-name">{{ $namaUser }}</span>
          <span class="profile-role">Administrator</span>
        </span>
        <span class="avatar">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="#fff"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7z"/></svg>
        </span>
      </button>
    </header>

    <main class="content">
      @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

{{-- ============ POPUP PROFIL AKUN ============ --}}
<div class="modal" id="profileModal" aria-hidden="true">
  <div class="modal-card" role="dialog" aria-labelledby="profileTitle">
    <div class="modal-head"></div>
    <div class="modal-avatar">
      <svg viewBox="0 0 24 24" width="44" height="44" fill="#fff"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7z"/></svg>
    </div>

    <div class="modal-body">
      <h3 id="profileTitle">Profil Akun</h3>
      <span class="pill">Administrator</span>

      <dl class="info">
        <div><dt>Nama Pengguna</dt><dd>:</dd><dd class="val">{{ $namaUser }}</dd></div>
        <div><dt>Status</dt><dd>:</dd><dd class="val">Online</dd></div>
        <div><dt>Hak Akses</dt><dd>:</dd><dd class="val">Administrator</dd></div>
      </dl>
          </dl>

      <a href="{{ route('profil.edit') }}" class="modal-link">Ubah profil &amp; password</a>

      <div class="modal-actions">
      <div class="modal-actions">
        <button type="button" class="btn-close" id="closeProfile">Tutup</button>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn-logout">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
            Keluar
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  const modal = document.getElementById('profileModal');
  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('backdrop');

  const openModal  = () => { modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); };
  const closeModal = () => { modal.classList.remove('show'); modal.setAttribute('aria-hidden', 'true'); };

  document.getElementById('openProfile').addEventListener('click', openModal);
  document.getElementById('closeProfile').addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

  const toggleMenu = (open) => {
    sidebar.classList.toggle('open', open);
    backdrop.classList.toggle('show', open);
  };
  document.getElementById('burger').addEventListener('click', () => toggleMenu(true));
  backdrop.addEventListener('click', () => toggleMenu(false));
</script>
</body>
</html>
