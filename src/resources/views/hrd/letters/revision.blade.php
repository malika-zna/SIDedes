@extends('layouts.hrd', ['breadcrumb' => 'Permohonan pegawai', 'active' => 'queue'])

@section('content')
  @php
    use App\Support\BaakUi;
    $isPreview = BaakUi::isPreview();
    $data = BaakUi::letter($letter);
    $parts = ['Ditujukan kepada', 'Keperluan', 'Keterangan tambahan', 'Data pegawai'];
    $part = $data->recipient === '—' ? 'Ditujukan kepada' : '';
  @endphp

  <x-baak.heading title="Minta revisi" description="Jelaskan data apa yang perlu dilengkapi pegawai agar permohonan dapat ditinjau kembali" />
  <x-baak.banner :title="$data->title" :letter="$data" :badges="[$data->status]" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="px-[19px] py-[17px]">
      <form method="POST" action="{{ $isPreview ? '#' : route('hrd.letters.request-revision', $data->id) }}" @if($isPreview) data-preview-form @endif class="flex flex-col gap-[13px]">
        @csrf
        <x-baak.section-title title="Catatan HRD" description="Catatan ini tampil pada detail permohonan dan formulir perbaikan" />
        <x-baak.input label="Bagian yang perlu diperbaiki" name="part" :value="$part" :options="$parts" />
        <x-baak.input label="Catatan untuk pegawai" name="note" rows="4" maxlength="1000"
          placeholder="Contoh: Isi kolom Ditujukan kepada dengan nama lengkap bank penerima" :value="$isPreview ? 'Isi kolom Ditujukan kepada dengan nama lengkap bank penerima' : ''" />
        <x-baak.note title="Status berubah menjadi Perlu revisi" icon="edit-blue-16" tone="blue">Permohonan kembali ke antrean tinjauan setelah data diperbaiki</x-baak.note>
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button :href="BaakUi::letterUrl($data->id, 'hrd-review')">Batal</x-baak.button>
          <x-baak.button type="submit" variant="primary" icon="send-white-16">Kirim permintaan revisi</x-baak.button>
        </div>
      </form>
    </x-baak.card>
    <x-baak.details :letter="$data" unit="HRD" noun="permohonan">
      <x-baak.note title="Isian saat ini" icon="doc-green-16">{{ $data->recipient === '—' ? 'Penerima surat belum diisi' : $data->detail }}</x-baak.note>
    </x-baak.details>
  </div>
@endsection
