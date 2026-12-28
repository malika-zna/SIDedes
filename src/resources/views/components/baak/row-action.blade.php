@props(['href', 'about' => ''])
<a href="{{ $href }}" class="inline-flex min-h-6 items-center gap-1.5 text-body font-semibold whitespace-nowrap text-baak-green hover:underline">
  {{ $slot }}<span class="sr-only"> {{ $about }}</span>
  <x-baak.icon name="chevron-green-13" />
</a>
