@if (!empty($items) && count($items))
  <nav class="mb-6 flex items-center gap-2 text-xs text-muted" aria-label="Breadcrumb">
    @foreach ($items as $i => $item)
      @if ($i > 0)
        <span class="text-border">/</span>
      @endif

      @if (!empty($item['url']) && $i < count($items) - 1)
        <a class="transition hover:text-white" href="{{ $item['url'] }}">{{ $item['label'] }}</a>
      @else
        <span class="text-white/80">{{ $item['label'] }}</span>
      @endif
    @endforeach
  </nav>
@endif
