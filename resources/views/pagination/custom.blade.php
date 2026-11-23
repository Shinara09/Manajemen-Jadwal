@if ($paginator->hasPages())
<nav class="pager" role="navigation" aria-label="Navigasi halaman">
  <span class="pager-info">Menampilkan {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data</span>

  <div class="pager-links">
    @if ($paginator->onFirstPage())
      <span class="pg disabled">&lsaquo;</span>
    @else
      <a class="pg" href="{{ $paginator->previousPageUrl() }}">&lsaquo;</a>
    @endif

    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="pg dots">{{ $element }}</span>
      @endif

      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="pg active">{{ $page }}</span>
          @else
            <a class="pg" href="{{ $url }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    @if ($paginator->hasMorePages())
      <a class="pg" href="{{ $paginator->nextPageUrl() }}">&rsaquo;</a>
    @else
      <span class="pg disabled">&rsaquo;</span>
    @endif
  </div>
</nav>
@endif
