@extends('layouts.baak', ['breadcrumb' => 'Surat terbit', 'active' => 'issued'])

@section('content')
  @php
    use App\Support\BaakUi;

    $isPreview = BaakUi::isPreview();
    $data = BaakUi::letter($letter);
  @endphp

  <x-baak.heading title="Surat berhasil diterbitkan" :description="$data->title . ' kini tersedia untuk mahasiswa di Pengajuan saya'" />
  <x-baak.banner :title="$data->title . ' telah terbit'" :letter="$data" :badges="['Terbit']" icon="send-white-22" plain />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="flex flex-col gap-4 px-[19px] py-[17px]">
      <x-baak.section-title title="Bukti penerbitan" description="Pengajuan ini telah selesai diproses oleh BAAK" />
      <dl class="grid gap-4 sm:grid-cols-2">
        <x-baak.field label="Nomor pengajuan">{{ $data->ref }}</x-baak.field>
        <x-baak.field label="Waktu terbit">{{ BaakUi::dateTime($data->issued_at) }}</x-baak.field>
        @if($data->issuer)
          <x-baak.field label="Diterbitkan oleh">{{ $data->issuer }}, BAAK</x-baak.field>
        @else
          <x-baak.field label="Nomor surat">{{ $data->number ?? '—' }}</x-baak.field>
        @endif
        <x-baak.field label="Template surat">{{ $data->title }}</x-baak.field>
      </dl>
      <div class="h-px bg-baak-line"></div>
      <div class="flex flex-wrap items-center gap-2.5 rounded-[22px] border border-[#d6ecda] bg-[#eef9f0] px-[13px] py-3">
        <span class="rounded-[13px] bg-[#dff4e3] p-2"><x-baak.icon name="doc-success-18" /></span>
        <div class="min-w-0 flex-1">
          <h3 class="truncate text-[14px]/[20px] font-bold">{{ $data->file }}</h3>
          <p class="mt-0.5 text-[12px]/[17px] text-baak-muted">{{ $isPreview ? 'Dokumen contoh, 1 halaman' : 'Unduh berkas PDF surat' }}</p>
        </div>
        <x-baak.button :href="$isPreview ? BaakUi::letterUrl($data->id, 'template-preview') : route('letters.pdf', $data->id)" icon="chevron-green-16">Lihat surat</x-baak.button>
      </div>
      <div class="h-px bg-baak-line"></div>
      <div class="flex flex-wrap items-center justify-between gap-2">
        <x-baak.button :href="BaakUi::url('/letters')">Kembali ke antrean</x-baak.button>
        <x-baak.button :href="BaakUi::url('/letters', ['status' => 'Terbit'])" variant="primary" icon="chevron-white-16">Buka surat terbit</x-baak.button>
      </div>
    </x-baak.card>

    <x-baak.details :letter="$data" issued />
  </div>
@endsection
