{{-- Pratinjau surat untuk BAAK dan HRD. Butuh: $role, $letter --}}
@php
  use App\Support\BaakUi;
  use App\Support\LetterTemplate;

  $isPreview = BaakUi::isPreview();
  $data = BaakUi::letter($letter);
  $issued = $data->status === 'Terbit';
  $hrd = $role === 'HRD';
  $go = fn(string $action) => BaakUi::letterUrl($data->id, ($hrd ? 'hrd-' : '') . $action);
  $noun = $hrd ? 'permohonan' : 'pengajuan';
  $ready = $isPreview || $data->status === 'Diverifikasi';
@endphp

<x-baak.heading title="Pratinjau surat dari template" :description="$hrd ? 'Periksa draf yang dibuat dari template dan data permohonan yang sudah lengkap' : 'Tinjau hasil pengisian template sebelum menerbitkan surat akademik'">
  @if($issued)
    <x-baak.button :href="$go('published')">Kembali ke bukti penerbitan</x-baak.button>
  @else
    <x-baak.button :href="$go($hrd ? 'review' : 'verify')">Kembali ke detail</x-baak.button>
    @if($ready)<x-baak.button :href="$go('publish-confirm')" variant="primary" icon="send-white-16">Lanjut ke penerbitan</x-baak.button>@endif
  @endif
</x-baak.heading>

<div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
  <x-baak.card class="overflow-hidden">
    <div class="flex items-center gap-[9px] px-3.5 py-[9px]">
      <span class="rounded-[10px] bg-baak-soft p-1.5"><x-baak.icon name="doc-green-16" /></span>
      <h2 class="min-w-0 flex-1 truncate text-[13px]/[18px] font-semibold">{{ $data->file }}</h2>
      <x-baak.badge :label="$issued ? 'Terbit' : 'Draf'" />
    </div>
    <div class="bg-[#e6f2ed] px-3 py-3.5 sm:px-[18px]">
      <x-baak.surat :doc="LetterTemplate::document($letter)" :tag="$isPreview ? 'DOKUMEN CONTOH  /  TIDAK BERLAKU' : ($issued ? 'SALINAN PRATINJAU' : 'DRAF  /  BELUM BERLAKU')"
        :number="$issued ? $data->number : 'dibuat saat surat terbit'" :date="BaakUi::date($issued ? $data->issued_at : now(), 'j F Y')" :signature="$data->signature" :unit="$hrd ? 'Bagian Sumber Daya Manusia (HRD)' : null" />
    </div>
  </x-baak.card>

  <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
    <p class="text-[12px]/[16px] font-semibold text-baak-green">Template surat</p>
    <h2 class="text-[19px]/[27px] font-bold">{{ $data->title }}</h2>
    <div><x-baak.badge :label="$isPreview && !$issued ? 'Diverifikasi' : $data->status" /></div>
    <dl class="flex flex-col gap-[13px]">
      <x-baak.field label="No. {{ $noun }}">{{ $data->ref }}</x-baak.field>
      <x-baak.field label="Pemohon">{{ $data->applicant }}</x-baak.field>
      <div class="h-px bg-baak-line" role="presentation"></div>
      @if($hrd)
        <x-baak.field label="Data template">Profil kepegawaian dan permohonan pegawai</x-baak.field>
        @if($data->recipient !== '—')<x-baak.field :label="$data->resubmitted ? 'Tujuan setelah revisi' : 'Tujuan surat'">{{ $data->recipient }}</x-baak.field>@endif
      @endif
      <x-baak.field label="Format nomor surat">{{ LetterTemplate::numberFormat($letter->category) }}</x-baak.field>
      <x-baak.field label="Penanda tangan">{{ LetterTemplate::signerRole($letter->category) }}</x-baak.field>
      @if($data->checked_at)<x-baak.field label="Pemeriksaan terakhir">{{ BaakUi::dateTime($data->checked_at) }}</x-baak.field>@endif
    </dl>
    @unless($issued)
      <x-baak.note title="Periksa tanggal dan tujuan" icon="doc-green-16">Dua bagian ini paling sering salah. Pilih Minta revisi jika ada yang tidak sesuai.</x-baak.note>
    @endunless
  </x-baak.card>
</div>
