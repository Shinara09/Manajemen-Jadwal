@extends('layouts.app')

@section('title', 'Profil Akun')
@section('breadcrumb', 'Profil')

@section('content')
  <h1 class="page-title">Profil Akun</h1>
  <p class="page-sub">Kelola data akun dan keamanan password.</p>

  {{-- ===== DATA AKUN ===== --}}
  <form class="form-card narrow flat" method="POST" action="{{ route('profil.update') }}">
    @csrf
    @method('PUT')

    <h2 class="card-title">Data Akun</h2>

    <div class="form-grid one">
      <div class="form-field">
        <label for="nama">NAMA LENGKAP</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', auth()->user()->nama) }}" placeholder="Contoh : Farel Pratama" class="@error('nama') invalid @enderror">
        @error('nama') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field">
        <label for="username">USERNAME</label>
        <input type="text" id="username" name="username" value="{{ old('username', auth()->user()->username) }}" placeholder="Username untuk login" class="@error('username') invalid @enderror" required>
        @error('username') <span class="field-error">{{ $message }}</span> @enderror
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn-primary">Simpan Profil</button>
    </div>
  </form>

  {{-- ===== GANTI PASSWORD ===== --}}
  <form class="form-card narrow flat" method="POST" action="{{ route('profil.password') }}">
    @csrf
    @method('PUT')

    <h2 class="card-title">Ganti Password</h2>

    <div class="form-grid one">
      <div class="form-field">
        <label for="password_lama">PASSWORD LAMA</label>
        <input type="password" id="password_lama" name="password_lama" class="pw @error('password_lama') invalid @enderror" autocomplete="current-password" required>
        @error('password_lama') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field">
        <label for="password">PASSWORD BARU</label>
        <input type="password" id="password" name="password" class="pw @error('password') invalid @enderror" autocomplete="new-password" required>
        <span class="hint">Minimal 8 karakter.</span>
        @error('password') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-field">
        <label for="password_confirmation">ULANGI PASSWORD BARU</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="pw" autocomplete="new-password" required>
      </div>

      <label class="check-row">
        <input type="checkbox" id="tampilPw"> Tampilkan password
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn-primary">Ganti Password</button>
    </div>
  </form>

  <script>
    document.getElementById('tampilPw').addEventListener('change', function () {
      document.querySelectorAll('.pw').forEach(function (i) {
        i.type = this.checked ? 'text' : 'password';
      }, this);
    });
  </script>
@endsection
