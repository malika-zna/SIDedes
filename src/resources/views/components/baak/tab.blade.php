@props(['href', 'active' => false])
<a href="{{ $href }}" @if($active) aria-current="page" @endif
  @class([
    'rounded-[17.5px] border px-[14px] py-2 text-[12px]/[17px] font-semibold whitespace-nowrap transition',
    'border-baak-soft bg-baak-soft text-baak-green' => $active,
    'border-baak-border bg-white text-baak-muted hover:bg-baak-box' => !$active,
  ])>{{ $slot }}</a>
