@props(['href', 'active' => false])
<a href="{{ $href }}" @if($active) aria-current="page" @endif
  @class([
    'rounded-control border px-3.5 py-2 text-body font-semibold whitespace-nowrap transition',
    'border-baak-soft bg-baak-soft text-baak-green' => $active,
    'border-baak-border bg-white text-baak-muted hover:bg-baak-box' => !$active,
  ])>{{ $slot }}</a>
