@props(['label', 'value', 'icon', 'tone'])
@php
  $tones = ['amber' => 'bg-[#fff2d6]', 'red' => 'bg-[#fde8e4]', 'green' => 'bg-[#dff4e3]', 'soft' => 'bg-baak-soft', 'blue' => 'bg-[#e1f1fd]'];
@endphp
<x-baak.card class="flex flex-col gap-[7px] px-[19px] py-[17px]">
  <div class="flex items-center justify-between gap-2">
    <span class="text-[13px]/[18px] font-semibold text-baak-muted">{{ $label }}</span>
    <span class="shrink-0 rounded-[11px] p-[7px] {{ $tones[$tone] }}"><x-baak.icon :name="$icon" /></span>
  </div>
  <strong class="text-[28px]/[33px] font-bold">{{ $value }}</strong>
</x-baak.card>
