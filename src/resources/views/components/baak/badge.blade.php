@props(['label', 'tone' => null, 'icon' => null])
@php
  $tone ??= match (true) {
    in_array($label, ['Menunggu', 'Menunggu diambil']) => 'amber',
    in_array($label, ['Perlu revisi', 'Ditolak', 'Kedaluwarsa']) => 'red',
    in_array($label, ['Terbit', 'Aktif', 'Siap diunduh', 'Data sesuai', 'Diizinkan', 'Selesai']) => 'green',
    in_array($label, ['Diverifikasi', 'Dikirim ulang', 'Dikirim lewat WA']) => 'blue',
    default => 'soft',
  };
  $colors = [
    'amber' => 'bg-[#fff2d6] text-[#7c4a05]',
    'red' => 'bg-[#fde8e4] text-[#9a3b2e]',
    'green' => 'bg-[#dff4e3] text-[#24633a]',
    'blue' => 'bg-[#e1f1fd] text-[#1f5c8a]',
    'soft' => 'bg-baak-soft text-baak-green',
  ];
@endphp
<span {{ $attributes->class(['inline-flex shrink-0 items-center rounded-xl px-2 py-1 text-[11px]/[16px] font-bold whitespace-nowrap', $colors[$tone]]) }}>@if($icon)<x-baak.icon :name="$icon" />@endif{{ $label }}</span>
