@props(['eyebrow', 'title'])
{{-- Panel samping kanan --}}
<x-baak.card {{ $attributes->class('flex flex-col gap-[15px] px-[22px] py-5') }}>
  <p class="text-[12px]/[16px] font-semibold text-baak-green">{{ $eyebrow }}</p>
  <h2 class="text-[21px]/[30px] font-bold">{{ $title }}</h2>
  {{ $slot }}
</x-baak.card>
