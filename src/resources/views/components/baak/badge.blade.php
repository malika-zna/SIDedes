@props(['label', 'tone' => null, 'icon' => null])
@php
  $tone ??= match (true) {
    in_array($label, ['Menunggu', 'Menunggu diambil']) => 'amber',
    in_array($label, ['Perlu revisi', 'Ditolak']) => 'red',
    in_array($label, ['Terbit', 'Aktif', 'Siap diunduh', 'Data sesuai']) => 'green',
    in_array($label, ['Diverifikasi', 'Dikirim ulang', 'Dikirim lewat WA']) => 'blue',
    default => 'soft',
  };
  $colors = [
    'amber' => 'bg-baak-amber text-baak-amber-ink',
    'red' => 'bg-baak-red text-baak-red-ink',
    'green' => 'bg-baak-success text-baak-success-ink',
    'blue' => 'bg-baak-blue text-baak-blue-ink',
    'soft' => 'bg-baak-soft text-baak-green',
  ];
@endphp
<span {{ $attributes->class(['inline-flex shrink-0 items-center rounded-badge px-2 py-1 text-note font-semibold whitespace-nowrap', $colors[$tone]]) }}>@if($icon)<x-baak.icon :name="$icon" />@endif{{ $label }}</span>
