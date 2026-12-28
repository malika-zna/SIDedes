{{-- compact: tiga kartu sebaris di HP, tanpa ikon dan keterangan. --}}
@props(['compact' => false, 'label', 'value', 'icon', 'tone', 'hint' => null, 'href' => null])
@php
  $tones = ['amber' => 'bg-baak-amber', 'red' => 'bg-baak-red', 'green' => 'bg-baak-success', 'soft' => 'bg-baak-tile'];
@endphp
<{{ $href ? 'a' : 'div' }} @if($href) href="{{ $href }}" @endif
  {{ $attributes->class(['flex min-w-0 flex-col rounded-card border border-baak-border bg-white px-3.5 py-3 sm:px-5 sm:py-4', 'transition hover:border-baak-green active:scale-[0.98]' => $href]) }}>
  <span class="flex items-start justify-between gap-2">
    <span class="text-body font-semibold text-baak-menu">{{ $label }}</span>
    <span class="shrink-0 rounded-control p-2 sm:p-2.5 {{ $tones[$tone] }} {{ $compact ? 'max-sm:hidden' : '' }}"><x-baak.icon :name="$icon" class="size-4" /></span>
  </span>
  <strong class="mt-auto text-number font-bold whitespace-nowrap {{ $compact ? 'max-sm:text-heading' : '' }}">{{ $value }}</strong>
  @if($hint)
    <span class="mt-1 {{ $compact ? 'hidden sm:flex' : 'flex' }} items-center justify-between gap-2 text-note text-baak-muted">
      {{ $hint }}@if($href)<x-baak.icon name="chevron-gray-14" class="max-sm:hidden" />@endif
    </span>
  @endif
</{{ $href ? 'a' : 'div' }}>
