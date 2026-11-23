<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Sistem Informasi Manajemen Jadwal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

  <main class="login-card">

    <section class="panel-brand">
      <div class="brand-icon">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M9 4H7a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/>
          <rect x="9" y="2.5" width="6" height="3" rx="1"/>
          <path d="m9 14 2 2 4-4"/>
        </svg>
      </div>

      <h1 class="brand-title">Sistem informasi<br>Manajemen Jadwal</h1>
      <p class="brand-desc">Kelola jadwal pelajaran, data guru, dan fasilitas ruangan dengan lebih mudah dan cepat!</p>

      <svg class="brand-watermark" viewBox="0 0 300 300" aria-hidden="true">
        <rect x="20" y="40" width="240" height="220" rx="6" fill="none" stroke="currentColor" stroke-width="22"/>
        <rect x="20" y="40" width="240" height="50" fill="currentColor"/>
        <rect x="65" y="10" width="22" height="55" fill="currentColor"/>
        <rect x="193" y="10" width="22" height="55" fill="currentColor"/>
        <rect x="50" y="115" width="30" height="30" fill="currentColor"/>
        <rect x="105" y="115" width="30" height="30" fill="currentColor"/>
        <rect x="160" y="115" width="30" height="30" fill="currentColor"/>
        <rect x="50" y="165" width="30" height="30" fill="currentColor"/>
        <rect x="105" y="165" width="30" height="30" fill="currentColor"/>
        <circle cx="205" cy="205" r="78" fill="#007a52" stroke="currentColor" stroke-width="22"/>
        <path d="M205 150v58h42" fill="none" stroke="currentColor" stroke-width="22" stroke-linecap="square"/>
      </svg>
    </section>

    <section class="panel-form">
      <h2 class="form-title">Selamat datang!</h2>
      <p class="form-subtitle">Silahkan masukkan detail akun anda<br>untuk masuk ke dashboard admin</p>

      <form action="{{ route('login.proses') }}" method="POST" class="form">
        @csrf

        @if ($errors->any())
          <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="field">
          <label for="username">USERNAME</label>
          <div class="input-wrap">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="12" r="10"/>
              <circle cx="12" cy="10" r="3.2"/>
              <path d="M5.8 18.6c1.4-2.3 3.6-3.4 6.2-3.4s4.8 1.1 6.2 3.4"/>
            </svg>
            <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username anda" autocomplete="username" required autofocus>
          </div>
        </div>

        <div class="field">
          <label for="password">PASSWORD</label>
          <div class="input-wrap">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="4.5" y="10.5" width="15" height="10" rx="2"/>
              <path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/>
              <circle cx="12" cy="15.5" r="1.3"/>
            </svg>
            <input type="password" id="password" name="password" placeholder="Masukkan password anda" autocomplete="current-password" required>
          </div>
        </div>

        <div class="form-options">
          <label class="remember">
            <input type="checkbox" name="remember" value="1" checked>
            <span>Ingat saya</span>
          </label>
          <a href="#" class="forgot">Lupa password?</a>
        </div>

        <button type="submit" class="btn-login">
          <span>Masuk Ke Dashboard</span>
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <path d="m16 17 5-5-5-5"/>
            <path d="M21 12H9"/>
          </svg>
        </button>
      </form>
    </section>

  </main>

</body>
</html>
