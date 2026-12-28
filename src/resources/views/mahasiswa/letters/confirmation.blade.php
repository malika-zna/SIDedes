@extends('layouts.mahasiswa', ['breadcrumb' => 'Pengajuan saya', 'active' => 'letters'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\MahasiswaUi;

    $data = BaakUi::letter($letter);
    [$label, $tone, $icon] = MahasiswaUi::statusBadge($data->status);
  @endphp

  <x-baak.heading title="Pengajuan terkirim" :description="'Simpan nomor pengajuan untuk melacak ' . $data->title . ' Anda'" />
  <x-mahasiswa.stepper :current="3" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="flex flex-col gap-4.5 px-5 py-5">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-3.5">
          <span class="grid size-12 shrink-0 animate-pop place-items-center rounded-control bg-baak-green"><x-baak.icon name="check-white-18" /></span>
          <div>
            <p class="text-note font-semibold text-baak-green">Nomor pengajuan</p>
            <h2 class="mt-0.5 text-heading font-bold">{{ $data->ref }}</h2>
          </div>
        </div>
        <x-baak.badge :label="$label" :tone="$tone" :icon="$icon" class="gap-1.5" />
      </div>
      <div class="h-px bg-baak-line"></div>
      <dl class="grid gap-x-4 gap-y-4.5 sm:grid-cols-2">
        <x-baak.field label="Jenis surat">{{ $data->title }}</x-baak.field>
        <x-baak.field label="Dikirim pada">{{ BaakUi::dateTime($data->created_at) }}</x-baak.field>
        <x-baak.field label="Pemohon">{{ $data->name }}</x-baak.field>
        <x-baak.field label="Keperluan">{{ $data->purpose }}</x-baak.field>
      </dl>
      <div class="h-px bg-baak-line"></div>
      <div class="flex flex-wrap items-center justify-between gap-2">
        <x-baak.button large :href="MahasiswaUi::url('/')" icon="back-green-16">Kembali ke dasbor</x-baak.button>
        <x-baak.button large :href="MahasiswaUi::letterUrl($data->id)" variant="primary" icon-end="arrow-white-16">Lihat status pengajuan</x-baak.button>
      </div>
    </x-baak.card>

    <x-mahasiswa.side eyebrow="Setelah pengajuan" title="Apa selanjutnya?">
      <x-mahasiswa.tip icon="shield-green-16" title="BAAK memeriksa pengajuan">Pantau jika ada data yang harus diperbaiki</x-mahasiswa.tip>
      <x-mahasiswa.tip icon="download-soft-16" title="Unduh surat setelah terbit">Surat dapat diunduh dari detail pengajuan setelah diterbitkan</x-mahasiswa.tip>
      <a href="{{ MahasiswaUi::url('/letters') }}" class="flex items-start gap-2.5 rounded-control bg-baak-head px-3 py-3 text-note font-semibold hover:bg-baak-soft">
        <x-baak.icon name="info-green-17" />Lacak di Pengajuan saya
      </a>
    </x-mahasiswa.side>
  </div>
@endsection
