<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AlurSkonsa - Sistem Informasi Manajemen Jadwal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

  {{-- ============ NAVBAR ============ --}}
  <header class="nav">
    <div class="wrap nav-in">
      <a href="{{ route('home') }}" class="logo">
        <span class="logo-icon">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H7a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/><rect x="9" y="2.5" width="6" height="3" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
        </span>
        <span class="logo-text">Alur<b>Skonsa</b></span>
      </a>

      <nav class="nav-links">
        <a href="#beranda">Beranda</a>
        <a href="#jadwal">Jadwal</a>
        <a href="#fitur">Fitur</a>
        <a href="#cara-kerja">Cara Kerja</a>
      </nav>

      @auth
        <a href="{{ route('dashboard') }}" class="btn btn-solid">Ke Dashboard</a>
      @else
        <a href="{{ route('login') }}" class="btn btn-solid">Masuk Admin</a>
      @endauth
    </div>
  </header>

  {{-- ============ HERO ============ --}}
  <section class="hero" id="beranda">
    <div class="wrap hero-in">

      <div class="hero-text">
        <span class="eyebrow"><i></i> Sistem Informasi Manajemen Jadwal</span>
        <h1>Jadwal pelajaran <em>tertata rapi</em>, tanpa bentrok.</h1>
        <p class="lead">
          Kelola <strong>{{ $jadwalAktif }} jadwal</strong> untuk <strong>{{ $totalKelas }} kelas</strong>,
          <strong>{{ $totalGuru }} guru</strong>, dan <strong>{{ $totalRuangan }} ruangan</strong> dalam satu tempat.
          Pantau jadwal mingguan dan unduh sebagai PDF kapan saja.
        </p>

        <div class="hero-cta">
          <a href="#jadwal" class="btn btn-solid btn-lg">Lihat Jadwal</a>
          @auth
            <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-lg">Buka Dashboard</a>
          @else
            <a href="{{ route('login') }}" class="btn btn-ghost btn-lg">Masuk Admin</a>
          @endauth
        </div>

        <div class="chips">
          <span class="chip">Bebas jadwal bentrok</span>
          <span class="chip">Unduh PDF</span>
          <span class="chip">Data selalu terbaru</span>
        </div>
      </div>

      {{-- kartu jadwal hari ini (data asli) --}}
      <aside class="live">
        <div class="live-head">
          <div>
            <small>Jadwal hari ini</small>
            <strong>{{ $tanggal }}</strong>
          </div>
          <span class="live-badge">Live</span>
        </div>

        @php($tampil = $berlangsung->isNotEmpty() ? $berlangsung : $berikutnya)

        @if ($tampil->isNotEmpty())
          <p class="live-label">{{ $berlangsung->isNotEmpty() ? 'Sedang berlangsung' : 'Pelajaran berikutnya' }}</p>

          @foreach ($tampil->take(4) as $j)
            <div class="live-item">
              <time>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</time>
              <div>
                <strong>{{ $j->mapel?->nama_mapel }}</strong>
                <small>{{ $j->kelas?->nama_kelas }} &middot; {{ $j->guru?->nama_guru }} &middot; {{ $j->ruangan?->nama_ruangan }}</small>
              </div>
            </div>
          @endforeach

          @if ($tampil->count() > 4)
            <a href="#jadwal" class="live-more">+{{ $tampil->count() - 4 }} jadwal lainnya &rarr;</a>
          @endif
        @else
          <div class="live-empty">
            <strong>{{ $hariIni ? 'Tidak ada pelajaran saat ini' : 'Hari ini tidak ada jadwal' }}</strong>
            <span>{{ $hariIni ? 'Kegiatan belajar hari ini sudah selesai.' : 'Selamat beristirahat! Lihat jadwal hari lain di bawah.' }}</span>
            <a href="#jadwal" class="live-more">Lihat jadwal &rarr;</a>
          </div>
        @endif
      </aside>

    </div>
  </section>

  {{-- ============ STATISTIK ============ --}}
  <section class="wrap">
    <div class="stats">
      <div class="stat"><b>{{ $totalGuru }}</b><span>Guru</span></div>
      <div class="stat"><b>{{ $totalMapel }}</b><span>Mata Pelajaran</span></div>
      <div class="stat"><b>{{ $totalKelas }}</b><span>Kelas</span></div>
      <div class="stat"><b>{{ $totalRuangan }}</b><span>Ruangan</span></div>
      <div class="stat"><b>{{ $jadwalAktif }}</b><span>Jadwal Aktif</span></div>
    </div>
  </section>

  {{-- ============ JADWAL PELAJARAN (data asli) ============ --}}
  <section class="section" id="jadwal">
    <div class="wrap">
      <div class="head">
        <h2>Jadwal Pelajaran</h2>
        <p>Pilih hari dan kelas untuk melihat jadwal terbaru.</p>
      </div>

      <div class="toolbar">
        <div class="days">
          @foreach ($haris as $h)
            <a href="{{ route('home', ['hari' => $h->id_hari, 'kelas' => $filterKelas]) }}#jadwal"
               class="day {{ $hariAktif && $hariAktif->id_hari === $h->id_hari ? 'active' : '' }}">
              {{ $h->nama_hari }}
              @if ($hariIni && $hariIni->id_hari === $h->id_hari)
                <span class="today">Hari ini</span>
              @endif
            </a>
          @endforeach
        </div>

        <form method="GET" action="{{ route('home') }}#jadwal" class="kelas-form">
          @if ($hariAktif)
            <input type="hidden" name="hari" value="{{ $hariAktif->id_hari }}">
          @endif
          <select name="kelas" onchange="this.form.submit()" aria-label="Pilih kelas">
            <option value="">Semua kelas</option>
            @foreach ($kelasList as $k)
              <option value="{{ $k->id_kelas }}" @selected($filterKelas === $k->id_kelas)>{{ $k->nama_kelas }}</option>
            @endforeach
          </select>
        </form>
      </div>

      <div class="sched">
        <div class="sched-head">
          <span>Waktu</span>
          <span>Mata Pelajaran</span>
          <span>Guru</span>
          <span>Kelas</span>
          <span>Ruang</span>
        </div>

        @forelse ($jadwals as $j)
          @php($sedang = $berlangsung->contains('id_jadwal', $j->id_jadwal))
          <div class="sched-row {{ $sedang ? 'now' : '' }}">
            <time>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</time>
            <strong class="mapel">
              {{ $j->mapel?->nama_mapel }}
              @if ($sedang) <span class="badge-now">Berlangsung</span> @endif
            </strong>
            <span>{{ $j->guru?->nama_guru }}</span>
            <span><span class="pill">{{ $j->kelas?->nama_kelas }}</span></span>
            <span>{{ $j->ruangan?->nama_ruangan }}</span>
          </div>
        @empty
          <div class="sched-empty">
            Belum ada jadwal pada hari {{ $hariAktif?->nama_hari }}{{ $filterKelas ? ' untuk kelas ini' : '' }}.
          </div>
        @endforelse
      </div>
    </div>
  </section>

  {{-- ============ FITUR ============ --}}
  <section class="section alt" id="fitur">
    <div class="wrap">
      <div class="head">
        <h2>Semua yang dibutuhkan untuk mengatur jadwal</h2>
        <p>Fitur utama AlurSkonsa untuk membantu admin sekolah bekerja lebih rapi.</p>
      </div>

      <div class="features">
        <article class="card">
          <span class="ico"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.5-3.5 3-5.5 6.5-5.5s6 2 6.5 5.5"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18.5 14.8c1.7.7 2.8 2.4 3 5.2"/></svg></span>
          <h3>Data Master Lengkap</h3>
          <p>Kelola guru, mata pelajaran, kelas, dan ruangan dengan tambah, ubah, hapus, serta pencarian cepat.</p>
        </article>

        <article class="card">
          <span class="ico"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 2 20h20z"/><path d="M12 10v5M12 18v.5"/></svg></span>
          <h3>Bebas Jadwal Bentrok</h3>
          <p>Sistem menolak jadwal yang membuat guru, kelas, atau ruangan terpakai ganda di jam yang sama.</p>
        </article>

        <article class="card">
          <span class="ico"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg></span>
          <h3>Tampilan Mingguan</h3>
          <p>Lihat jadwal dalam grid Senin sampai Sabtu, per kelas maupun per guru, mudah dibaca sekilas.</p>
        </article>

        <article class="card">
          <span class="ico"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m7 11 5 5 5-5"/><path d="M5 21h14"/></svg></span>
          <h3>Unduh PDF &amp; Cetak</h3>
          <p>Jadwal siap dibagikan atau ditempel, dengan kop yang rapi dan tanggal cetak otomatis.</p>
        </article>

        <article class="card">
          <span class="ico"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h18l-7 9v6l-4 2v-8z"/></svg></span>
          <h3>Filter &amp; Pencarian</h3>
          <p>Saring jadwal berdasarkan hari dan kelas, atau cari data dengan kata kunci tanpa menggulir panjang.</p>
        </article>

        <article class="card">
          <span class="ico"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4.5" y="10.5" width="15" height="10" rx="2"/><path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/></svg></span>
          <h3>Akses Admin Aman</h3>
          <p>Halaman pengelolaan dilindungi login. Password tersimpan terenkripsi dan bisa diganti kapan saja.</p>
        </article>
      </div>
    </div>
  </section>

  {{-- ============ CARA KERJA ============ --}}
  <section class="section" id="cara-kerja">
    <div class="wrap">
      <div class="head">
        <h2>Cara kerjanya sederhana</h2>
        <p>Tiga langkah dari data kosong sampai jadwal siap dibagikan.</p>
      </div>

      <div class="steps">
        <div class="step"><span class="num">1</span><h3>Isi data master</h3><p>Masukkan guru, mata pelajaran, kelas, dan ruangan yang ada di sekolah.</p></div>
        <div class="step"><span class="num">2</span><h3>Susun jadwal</h3><p>Pilih hari, jam, guru, mapel, kelas, dan ruangan. Bentrok langsung diberi tahu.</p></div>
        <div class="step"><span class="num">3</span><h3>Pantau &amp; bagikan</h3><p>Lihat jadwal mingguan, lalu unduh PDF untuk dibagikan ke guru dan siswa.</p></div>
      </div>
    </div>
  </section>

  {{-- ============ AJAKAN MASUK ============ --}}
  <section class="wrap">
    <div class="cta">
      <div>
        <h2>Siap mengelola jadwal sekolah?</h2>
        <p>Masuk sebagai admin untuk mulai menyusun dan memantau jadwal pelajaran.</p>
      </div>
      @auth
        <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">Buka Dashboard</a>
      @else
        <a href="{{ route('login') }}" class="btn btn-light btn-lg">Masuk Admin</a>
      @endauth
    </div>
  </section>

  <footer class="footer">
    <div class="wrap footer-in">
      <a href="{{ route('home') }}" class="logo">
        <span class="logo-icon">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H7a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/><rect x="9" y="2.5" width="6" height="3" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
        </span>
        <span class="logo-text">Alur<b>Skonsa</b></span>
      </a>
      <span>&copy; {{ date('Y') }} AlurSkonsa &middot; Sistem Informasi Manajemen Jadwal</span>
    </div>
  </footer>

</body>
</html>
