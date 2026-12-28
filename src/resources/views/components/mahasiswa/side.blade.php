@props(['eyebrow', 'title'])
{{-- Panel samping kanan --}}
<x-baak.card {{ $attributes->class('flex flex-col gap-3.5 px-5 py-5') }}>
  <p class="text-note font-semibold text-baak-green">{{ $eyebrow }}</p>
  <h2 class="text-title font-bold">{{ $title }}</h2>
  {{ $slot }}
</x-baak.card>
