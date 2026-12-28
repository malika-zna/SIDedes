@props(['id', 'about' => ''])
@php $link = \App\Support\MahasiswaUi::download($id); @endphp
<{{ isset($link['href']) ? 'a' : 'button type=button' }} {{ $attributes->merge($link)->class('inline-flex cursor-pointer items-center gap-1.5 text-[12px]/[17px] font-semibold whitespace-nowrap text-baak-green hover:underline') }}>
  Unduh<span class="sr-only"> {{ $about }}</span>
  <x-baak.icon name="download-green-13" />
</{{ isset($link['href']) ? 'a' : 'button' }}>
