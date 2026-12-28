@props(['current'])
@php
  $steps = [
    ['Pilih jenis surat', 'Tentukan surat yang dibutuhkan'],
    ['Isi formulir', 'Lengkapi data pengajuan'],
    ['Konfirmasi', 'Terima nomor pengajuan'],
  ];
@endphp
<ol aria-label="Tahapan pengajuan" class="grid gap-2 rounded-[28px] border border-white bg-white p-2 shadow-baak-card sm:grid-cols-3">
  @foreach($steps as [$title, $description])
    @php $number = $loop->iteration; @endphp
    <li @if($number === $current) aria-current="step" @endif
      @class(['flex items-center gap-2.5 rounded-[26px] px-2.5 py-2', 'bg-baak-soft' => $number === $current])>
      <span @class([
        'grid size-[30px] shrink-0 place-items-center rounded-full text-[12px]/[17px] font-bold',
        'bg-baak-green text-white' => $number <= $current,
        'bg-[#e9f3ef] text-baak-muted' => $number > $current,
      ])>
        @if($number < $current)<x-baak.icon name="check-white-16" /><span class="sr-only">Selesai</span>@else{{ $number }}@endif
      </span>
      <span class="min-w-0">
        <span class="block text-[13px]/[18px] font-bold">{{ $title }}</span>
        <span class="mt-0.5 block text-[11px]/[16px] font-medium text-baak-muted">{{ $description }}</span>
      </span>
    </li>
  @endforeach
</ol>
