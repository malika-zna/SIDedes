@extends('layouts.mahasiswa', ['breadcrumb' => 'Pengajuan saya', 'active' => 'letters'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\MahasiswaUi;

    $data = BaakUi::letter($letter);
    // Hanya tahap yang sudah terjadi, dengan pengiriman ulang sebagai tahap terakhir.
    $steps = array_values(array_filter(MahasiswaUi::timeline($letter, $activity ?? []), fn($step) => $step['tone'] === 'done'));
    if ($steps) {
      $steps[array_key_last($steps)] = ['tone' => 'green', 'current' => true] + $steps[array_key_last($steps)];
    }
  @endphp

  <x-baak.heading title="Konfirmasi kirim ulang" :description="'Perbaikan ' . $data->title . ' sudah diterima dan akan diperiksa kembali oleh BAAK'" />
  <x-mahasiswa.banner title="Perbaikan berhasil dikirim" :reference="$data->ref" :status="$data->status" icon="check-white-18" plain />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="flex flex-col gap-3.5 px-[22px] py-5">
      <div>
        <h2 class="text-[20px]/[28px] font-bold">Ringkasan kirim ulang</h2>
        <p class="mt-1 text-[13px]/[18px] text-baak-muted">Riwayat singkat untuk pengajuan {{ $data->title }}</p>
      </div>
      <x-mahasiswa.timeline :steps="$steps" current-label="Terkirim" />
      <x-mahasiswa.callout title="Apa selanjutnya?" icon="info-blue-17">BAAK akan memeriksa kembali pengajuan ini. Anda bisa memantau hasilnya di Pengajuan saya.</x-mahasiswa.callout>
    </x-baak.card>
    <x-mahasiswa.details :letter="$data" />
  </div>

  <div class="flex flex-wrap items-center justify-between gap-2">
    <x-baak.button large :href="MahasiswaUi::url('/letters')" icon="back-green-16">Kembali ke Pengajuan saya</x-baak.button>
    <x-baak.button large :href="MahasiswaUi::letterUrl($data->id)" variant="primary">Lihat status pengajuan</x-baak.button>
  </div>
@endsection
