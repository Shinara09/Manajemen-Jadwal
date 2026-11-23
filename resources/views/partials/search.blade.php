<form method="GET" class="search-box">
  <div class="search-field">
    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder ?? 'Cari...' }}">
    @if (request('q'))
      <a href="{{ url()->current() }}" class="search-clear" title="Hapus pencarian">&times;</a>
    @endif
  </div>
  <button type="submit" class="btn-primary">Cari</button>
</form>
