@php
  $name = $name ?? 'file';
  $size = $size ?? 20;
@endphp
<svg aria-hidden="true" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
  @switch($name)
    @case('grid')
      <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
      @break
    @case('file')
      <path d="M13 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10z"/><path d="M13 3v7h7M8 14h8m-8 3h6"/>
      @break
    @case('plus')
      <path d="M12 5v14M5 12h14"/>
      @break
    @case('history')
      <path d="M3 12a9 9 0 1 1 2.6 6.4M3 12V6m0 6h6m3-5v5l3 2"/>
      @break
    @case('shield')
      <path d="m12 22 3-2c4-2.7 6-5.8 6-12V5l-9-3-9 3v3c0 6.2 2 9.3 6 12z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>
      @break
    @case('help')
      <circle cx="12" cy="12" r="9"/><path d="M9 9a3 3 0 0 1 6 0c0 2-3 2-3 4m0 3h.01"/>
      @break
    @case('arrow')
      <path d="M4 12h15m-6-6 6 6-6 6"/>
      @break
    @case('chevron')
      <path d="m6 9 6 6 6-6"/>
      @break
    @case('right')
      <path d="m9 6 6 6-6 6"/>
      @break
    @case('bell')
      <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/>
      @break
    @case('clock')
      <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
      @break
    @case('process')
      <path d="M20 7v5h-5M4 17v-5h5m-4-3a8 8 0 0 1 13-4l2 3M4 16l2 3a8 8 0 0 0 13-4"/>
      @break
    @case('check')
      <circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>
      @break
    @case('eye')
      <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"/><circle cx="12" cy="12" r="2.5"/>
      @break
    @case('download')
      <path d="M12 3v12m-4-4 4 4 4-4M5 16v4h14v-4"/>
      @break
    @case('qr')
      <rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="3" y="15" width="6" height="6" rx="1"/><path d="M15 15h3v3h3m-6 3v-3m6-3v-2m-9 0v-2m-5 1H3m9-7V3"/>
      @break
    @case('headset')
      <path d="M3 13v-2a9 9 0 0 1 18 0v2m0 4v1a3 3 0 0 1-3 3h-4"/><rect x="3" y="11" width="5" height="7" rx="2"/><rect x="16" y="11" width="5" height="7" rx="2"/>
      @break
    @case('school')
      <path d="m2 8 10-5 10 5-10 5zM6 10v6c3 3 9 3 12 0v-6m4-2v7M3 21h18"/>
      @break
    @case('menu')
      <path d="M4 6h16M4 12h16M4 18h16"/>
      @break
    @case('close')
      <path d="m6 6 12 12M18 6 6 18"/>
      @break
    @case('users')
      <circle cx="9" cy="7" r="3"/><path d="M3 20v-2a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v2m2-16a3 3 0 0 1 0 6m1 3a5 5 0 0 1 3 5v2"/>
      @break
    @case('edit')
      <path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
      @break
  @endswitch
</svg>