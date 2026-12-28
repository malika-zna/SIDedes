@props(['href' => null, 'variant' => 'outline', 'icon' => null, 'iconEnd' => null, 'large' => false])
@php
  $classes = [
    'inline-flex cursor-pointer items-center justify-center gap-2 text-body font-semibold whitespace-nowrap transition active:scale-[0.97]',
    $large ? 'min-h-11 px-5 py-2.5' : 'min-h-11 px-4 py-2.5',
    [
      'primary' => 'rounded-control border border-transparent bg-baak-green text-white hover:bg-baak-green-dark',
      'outline' => 'rounded-control border border-baak-border bg-white text-baak-green hover:bg-baak-box',
      'muted' => 'rounded-control border border-baak-border bg-baak-lock text-baak-lock-ink hover:bg-baak-lock-line',
    ][$variant],
  ];
@endphp
@if($href)
  <a href="{{ $href }}" {{ $attributes->class($classes) }}>
    @if($icon)<x-baak.icon :name="$icon" />@endif
    {{ $slot }}
    @if($iconEnd)<x-baak.icon :name="$iconEnd" />@endif
  </a>
@else
  <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>
    @if($icon)<x-baak.icon :name="$icon" />@endif
    {{ $slot }}
    @if($iconEnd)<x-baak.icon :name="$iconEnd" />@endif
  </button>
@endif
