@php
  $window = \Illuminate\Pagination\UrlWindow::make($paginator->onEachSide(1));
  $elements = array_filter([
      $window['first'] ?? null,
      $window['slider'] ?? null,
      $window['last'] ?? null,
  ]);
@endphp

@if ($paginator->hasPages())
  <div class="mt-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <p class="text-sm text-slate-500">
      Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results
    </p>

    <nav role="navigation" aria-label="Pagination Navigation" class="app-pagination">
      @if ($paginator->onFirstPage())
        <span class="app-page app-page-disabled">Previous</span>
      @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="app-page">Previous</a>
      @endif

      @foreach ($elements as $index => $element)
        @if (is_array($element))
          @if ($index > 0)
            <span class="app-page app-page-disabled">...</span>
          @endif

          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <span class="app-page app-page-active">{{ $page }}</span>
            @else
              <a href="{{ $url }}" class="app-page">{{ $page }}</a>
            @endif
          @endforeach
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="app-page">Next</a>
      @else
        <span class="app-page app-page-disabled">Next</span>
      @endif
    </nav>
  </div>
@endif
