@props(['letter'])
<x-mahasiswa.side eyebrow="Informasi surat" title="Rincian pengajuan">
  <dl class="flex flex-col gap-[15px]">
    <x-baak.field label="Pemohon">{{ $letter->applicant }}</x-baak.field>
    <div class="h-px bg-baak-line" role="presentation"></div>
    <x-baak.field label="Keperluan">{{ $letter->purpose }}</x-baak.field>
    @if($letter->recipient !== '—')
      <x-baak.field label="Ditujukan kepada">{{ $letter->recipient }}</x-baak.field>
    @endif
    <x-baak.field label="Unit pemroses">BAAK</x-baak.field>
    @if($letter->status === 'Terbit')
      <x-baak.field label="Tanggal terbit">{{ \App\Support\BaakUi::date($letter->issued_at, 'j F Y') }}</x-baak.field>
    @endif
  </dl>
  {{ $slot }}
</x-mahasiswa.side>
