@props(['current', 'interactive' => false])
{{-- interactive: setiap langkah menjadi tombol data-go-step yang bisa dibuka kapan saja (halaman Ajukan surat). --}}
@php
  $steps = [
    ['Pilih jenis surat', 'Tentukan surat yang dibutuhkan'],
    ['Isi formulir', 'Lengkapi data pengajuan'],
    ['Terkirim', 'Terima nomor pengajuan'],
  ];
  $tag = $interactive ? 'button' : 'div';
@endphp
<ol aria-label="Tahapan pengajuan" class="grid grid-cols-3 gap-1.5 rounded-card border border-baak-border bg-white p-1.5 sm:gap-2 sm:p-2">
  @foreach($steps as [$title, $description])
    @php
      $number = $loop->iteration;
      $isCurrent = $number === $current;
      $done = $number < $current && !($interactive && $current === 3 && $number === 2);
    @endphp
    <li class="min-w-0" @if($isCurrent) aria-current="step" @endif>
      <{{ $tag }} @if($interactive) type="button" data-go-step="{{ $number }}" @endif
        @class([
          'group flex h-full w-full items-center gap-2.5 rounded-control border px-1.5 py-2 text-center max-sm:flex-col max-sm:gap-1.5 sm:px-3 sm:text-left',
          'border-transparent bg-baak-soft' => $isCurrent,
          'border-transparent' => !$isCurrent,
          'cursor-pointer transition hover:border-baak-green hover:bg-baak-row' => $interactive && !$isCurrent,
        ])>
        <span @class([
          'grid size-[30px] shrink-0 place-items-center rounded-full text-body font-semibold',
          'bg-baak-green text-white' => $isCurrent || $done,
          'border-[1.5px] border-baak-green bg-white text-baak-green' => !$isCurrent && !$done && $interactive,
          'bg-baak-tile text-baak-muted' => !$isCurrent && !$done && !$interactive,
        ])>
          @if($done)<x-baak.icon name="check-white-16" /><span class="sr-only">Selesai</span>@else{{ $number }}@endif
        </span>
        <span class="min-w-0 flex-1">
          <span @class(['block text-note font-semibold sm:text-body', 'group-hover:underline' => $interactive && !$isCurrent])>{{ $title }}</span>
          <span class="block text-note text-baak-muted max-sm:hidden">{{ $description }}</span>
        </span>
        @if($interactive && !$isCurrent)<x-baak.icon name="chevron-gray-14" class="max-sm:hidden" />@endif
      </{{ $tag }}>
    </li>
  @endforeach
</ol>
