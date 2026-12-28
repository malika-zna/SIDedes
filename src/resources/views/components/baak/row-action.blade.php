@props(['href', 'about' => ''])
<a href="{{ $href }}" class="inline-flex items-center gap-1.5 text-[12px]/[17px] font-semibold whitespace-nowrap text-baak-green hover:underline">
  {{ $slot }}<span class="sr-only"> {{ $about }}</span>
  <x-baak.icon name="chevron-green-13" />
</a>
