@extends('layouts.baak', ['breadcrumb' => 'Antrean verifikasi', 'active' => 'queue'])

@section('content')
  @php
    use App\Support\BaakUi;

    $isPreview = BaakUi::isPreview();
    $data = BaakUi::letter($letter);
    $issued = $data->status === 'Terbit';
    $heading = str_starts_with($data->title, 'Surat Aktif')
      ? str_replace('Surat Aktif', 'Surat Keterangan Aktif', $data->title)
      : $data->title;
  @endphp

  <x-baak.heading title="Pratinjau surat dari template" description="Tinjau hasil pengisian template sebelum menerbitkan surat akademik">
    @if($issued)
      <x-baak.button :href="BaakUi::letterUrl($data->id, 'published')">Kembali ke bukti penerbitan</x-baak.button>
    @else
      <x-baak.button :href="BaakUi::letterUrl($data->id, 'verify')">Kembali ke detail</x-baak.button>
      <x-baak.button :href="BaakUi::letterUrl($data->id, 'publish-confirm')" variant="primary" icon="chevron-white-16">Lanjut ke penerbitan</x-baak.button>
    @endif
  </x-baak.heading>

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="overflow-hidden">
      <div class="flex items-center gap-[9px] px-3.5 py-[9px]">
        <span class="rounded-[10px] bg-baak-soft p-1.5"><x-baak.icon name="doc-green-16" /></span>
        <h2 class="min-w-0 flex-1 truncate text-[13px]/[18px] font-semibold">{{ $data->file }}</h2>
        <x-baak.badge label="Draf 1 halaman" />
      </div>
      <div class="bg-[#e6f2ed] px-3 py-3.5 sm:px-[18px]">
        <x-baak.paper :tag="$isPreview ? 'DOKUMEN CONTOH  /  TIDAK BERLAKU' : 'DRAF  /  BELUM BERLAKU'" :heading="$heading" :reference="$data->ref"
          :rows="['Nama' => $data->name, 'NIM' => $data->nim, 'Program studi' => $data->prodi, 'Semester' => $data->semester]"
          :purpose="$data->letter_purpose ?? 'Surat ini dibuat untuk keperluan ' . $data->purpose . '.'"
          :date="BaakUi::date($isPreview ? $data->issued_at : now(), 'j F Y')"
          :footnote="$isPreview ? 'Contoh untuk pratinjau SIDedes. Bukan surat resmi.' : 'Draf pratinjau. Nomor surat dibuat saat surat diterbitkan.'" />
      </div>
    </x-baak.card>

    <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
      <p class="text-[12px]/[16px] font-semibold text-baak-green">Template surat</p>
      <h2 class="text-[19px]/[27px] font-bold">{{ $data->title }}</h2>
      <div><x-baak.badge :label="$issued ? 'Terbit' : 'Diverifikasi'" /></div>
      <dl class="flex flex-col gap-[13px]">
        <x-baak.field label="No. pengajuan">{{ $data->ref }}</x-baak.field>
        <x-baak.field label="Pemohon">{{ $data->applicant }}</x-baak.field>
        <div class="h-px bg-baak-line" role="presentation"></div>
        <x-baak.field label="Data template">Profil akademik dan pengajuan mahasiswa</x-baak.field>
        @if($data->checked_at)
          <x-baak.field label="Pemeriksaan terakhir">{{ BaakUi::dateTime($data->checked_at) }}</x-baak.field>
        @endif
      </dl>
      @if($isPreview)
        <x-baak.note title="Dokumen contoh" icon="doc-green-16">Draf menggunakan data contoh dan bukan surat resmi</x-baak.note>
      @else
        <x-baak.note title="Draf surat" icon="doc-green-16">Tata letak PDF yang diterbitkan dapat berbeda dari pratinjau ini</x-baak.note>
      @endif
    </x-baak.card>
  </div>
@endsection
