@props(['href' => null, 'variant' => 'outline', 'icon' => null])
@php
  $classes = [
    'inline-flex cursor-pointer items-center justify-center gap-2 px-4 py-2.5 text-[13px]/[18px] font-semibold whitespace-nowrap transition',
    [
      'primary' => 'rounded-[19px] bg-baak-green text-white hover:bg-[#185a44]',
      'outline' => 'rounded-[20px] border border-baak-border bg-white text-baak-green hover:bg-baak-box',
      'muted' => 'rounded-[19px] bg-[#e9f3ef] text-baak-muted hover:bg-[#dcebe5]',
    ][$variant],
  ];
@endphp
@if($href)
  <a href="{{ $href }}" {{ $attributes->class($classes) }}>
    @if($icon)<x-baak.icon :name="$icon" />@endif
    {{ $slot }}
  </a>
@else
  <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>
    @if($icon)<x-baak.icon :name="$icon" />@endif
    {{ $slot }}
  </button>
@endif
