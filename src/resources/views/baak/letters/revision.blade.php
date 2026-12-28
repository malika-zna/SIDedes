@extends('layouts.baak', ['breadcrumb' => 'Antrean verifikasi', 'active' => 'queue'])

@section('content')
  @php
    use App\Support\BaakUi;

    $isPreview = BaakUi::isPreview();
    $data = BaakUi::letter($letter);
    $sampleNote = 'Tambahkan nama program beasiswa dan batas pengumpulan pada kolom Keterangan tambahan, lalu kirim ulang pengajuan';
  @endphp

  <x-baak.heading title="Minta revisi" description="Jelaskan apa yang perlu dilengkapi mahasiswa sebelum pengajuan dapat diperiksa kembali" />
  <x-baak.banner :title="$data->title" :letter="$data" :badges="[$data->status]" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="px-[19px] py-[17px]">
      <form method="{{ $isPreview ? 'GET' : 'POST' }}" class="flex flex-col gap-[13px]"
        action="{{ $isPreview ? url('/preview/letters') : route('baak.letters.request-revision', $data->id) }}">
        @if($isPreview)
          <input type="hidden" name="role" value="BAAK">
          <input type="hidden" name="status" value="Perlu revisi">
        @else
          @csrf
        @endif

        <x-baak.section-title title="Catatan BAAK" description="Catatan ini akan tampil pada detail pengajuan dan formulir perbaikan mahasiswa" />

        <div>
          <label for="revision-field" class="text-[12px]/[17px] font-semibold">Bagian yang perlu diperbaiki</label>
          <span class="relative mt-1.5 block">
            <input id="revision-field" type="text" value="Keterangan tambahan" readonly
              class="w-full rounded-[15px] border border-[#d5e6df] bg-baak-box px-3 py-[9px] pr-10 text-[14px]/[20px]" />
            <x-baak.icon name="doc-green-15" class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2" />
          </span>
        </div>

        <div>
          <label for="revision-note" class="text-[12px]/[17px] font-semibold">Catatan untuk mahasiswa *</label>
          <textarea id="revision-note" @if(!$isPreview) name="note" @endif required maxlength="1000"
            placeholder="Tuliskan bagian yang perlu dilengkapi"
            class="mt-1.5 block min-h-[111px] w-full rounded-[18px] border border-[#2f8a6a] bg-white p-3 text-[14px]/[21px] placeholder:text-baak-muted">{{ old('note', $isPreview ? $sampleNote : '') }}</textarea>
        </div>

        <x-baak.note title="Status berubah menjadi Perlu revisi" icon="edit-blue-16" tone="blue">Pengajuan kembali ke antrean verifikasi setelah mahasiswa mengirim perbaikan</x-baak.note>
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button :href="BaakUi::letterUrl($data->id, 'verify')">Batal</x-baak.button>
          <x-baak.button type="submit" variant="primary" icon="send-white-16">Kirim permintaan revisi</x-baak.button>
        </div>
      </form>
    </x-baak.card>

    <x-baak.details :letter="$data">
      <x-baak.note title="Isian saat ini" icon="doc-green-16">{{ $data->detail }}</x-baak.note>
    </x-baak.details>
  </div>
@endsection
