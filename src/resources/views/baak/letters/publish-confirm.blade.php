@extends('layouts.baak', ['breadcrumb' => 'Antrean verifikasi', 'active' => 'queue'])

@section('content')
  @php
    use App\Support\BaakUi;

    $isPreview = BaakUi::isPreview();
    $data = BaakUi::letter($letter);
    $identity = collect([$data->name, $data->nim, $data->prodi])->reject(fn($value) => $value === '—')->implode(', ');
    $checks = [
      ['Data mahasiswa telah diverifikasi', $identity],
      ['Draf dari template sudah siap', "{$data->file}, 1 halaman"],
    ];
  @endphp

  <x-baak.heading title="Konfirmasi penerbitan" description="Periksa sekali lagi sebelum surat tersedia untuk diunduh oleh mahasiswa" />
  <x-baak.banner :title="$data->title" :letter="$data" :badges="['Diverifikasi']" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="px-[19px] py-[17px]">
      <form method="{{ $isPreview ? 'GET' : 'POST' }}" class="flex flex-col gap-4"
        action="{{ $isPreview ? url("/preview/letters/{$data->id}/published") : route('baak.letters.publish', $data->id) }}">
        @if($isPreview)
          <input type="hidden" name="role" value="BAAK">
          @if(request()->boolean('resubmitted'))<input type="hidden" name="resubmitted" value="1">@endif
        @else
          @csrf
        @endif

        <x-baak.section-title :title="'Terbitkan ' . $data->title . '?'" :description="'Surat akan diterbitkan untuk ' . $data->name . ' dari pengajuan ' . $data->ref" />

        <ul class="flex flex-col gap-2.5 rounded-[22px] border border-baak-border bg-baak-box px-[13px] py-3">
          @foreach($checks as [$title, $description])
            <li class="flex items-center gap-2.5">
              <span class="shrink-0 rounded-[11px] bg-[#dff4e3] p-[7px]"><x-baak.icon name="doc-success-17" /></span>
              <div class="min-w-0">
                <p class="text-[13px]/[18px] font-bold">{{ $title }}</p>
                <p class="mt-0.5 text-[12px]/[17px] break-words text-baak-muted">{{ $description }}</p>
              </div>
            </li>
          @endforeach
        </ul>

        <x-baak.note title="Setelah diterbitkan" icon="send-green-16">Status menjadi Terbit dan mahasiswa dapat mengunduh PDF dari Pengajuan saya</x-baak.note>
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button :href="BaakUi::letterUrl($data->id, 'template-preview')">Kembali ke pratinjau</x-baak.button>
          <x-baak.button type="submit" variant="primary" icon="send-white-16">Ya, terbitkan surat</x-baak.button>
        </div>
      </form>
    </x-baak.card>

    <x-baak.details :letter="$data" />
  </div>
@endsection
