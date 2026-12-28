@props(['letter', 'issued' => false, 'unit' => 'BAAK', 'noun' => 'pengajuan', 'heading' => null])
<x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
  <p class="text-[12px]/[16px] font-semibold text-baak-green">{{ $heading ?? "Informasi {$noun}" }}</p>
  <h2 class="text-[19px]/[27px] font-bold">Rincian {{ $noun }}</h2>
  <dl class="flex flex-col gap-[13px]">
    <x-baak.field label="Nomor {{ $noun }}">{{ $letter->ref }}</x-baak.field>
    <x-baak.field label="Pemohon">{{ $letter->applicant }}</x-baak.field>
    <div class="h-px bg-baak-line" role="presentation"></div>
    <x-baak.field label="Keperluan">{{ $letter->purpose }}</x-baak.field>
    {{-- Surat akademik selain izin penelitian tidak mencantumkan penerima. --}}
    @if($letter->recipient !== '—' || $unit === 'HRD')
      <x-baak.field label="Ditujukan kepada">{{ $letter->recipient === '—' ? 'Belum diisi' : $letter->recipient }}</x-baak.field>
    @endif
    @if($issued)
      <x-baak.field label="Tanggal terbit">{{ \App\Support\BaakUi::date($letter->issued_at, 'j F Y') }}</x-baak.field>
    @else
      <x-baak.field label="Unit pemroses">{{ $unit }}</x-baak.field>
    @endif
  </dl>
  {{ $slot }}
</x-baak.card>
