@props(['label', 'value', 'hint', 'icon', 'tone'])
@php $tones = ['green' => 'bg-[#dff3e9]', 'amber' => 'bg-[#fff2d6]', 'blue' => 'bg-[#e1f1fd]', 'red' => 'bg-[#fde8e4]']; @endphp
<div class="flex flex-col gap-1.5 rounded-[28px] px-[19px] py-[17px] shadow-baak-card {{ $tones[$tone] }}">
  <div class="flex items-center justify-between gap-2">
    <span class="text-[13px]/[18px] font-semibold text-baak-menu">{{ $label }}</span>
    <span class="rounded-full bg-white p-[9px]"><x-baak.icon :name="$icon" /></span>
  </div>
  <strong class="text-[32px]/[38px] font-bold">{{ $value }}</strong>
  <span class="text-[12px]/[17px] text-baak-muted">{{ $hint }}</span>
</div>
