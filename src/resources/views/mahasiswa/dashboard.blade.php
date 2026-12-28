@extends('layouts.mahasiswa', ['breadcrumb' => 'Dasbor', 'active' => 'dashboard'])

@section('content')
  @php
    use App\Support\BaakSampleData;
    use App\Support\BaakUi;
    use App\Support\MahasiswaUi;

    $today = BaakUi::isPreview() ? BaakSampleData::today() : now();
    $firstName = explode(' ', trim((auth()->user() ?? $previewUser)->name))[0];
    $total = $stats['total'];
    $percent = $total > 0 ? (int) round($stats['issued'] / $total * 100) : 0;
    $circumference = 2 * M_PI * 40.02;
    $cards = [
      ['Total pengajuan', $total, 'Semua waktu', 'inbox-soft-16', 'bg-[#dff3e9]'],
      ['Dalam proses', $stats['pending'] + $stats['processing'], 'Sedang ditangani BAAK', 'clock-amber-16', 'bg-[#fff2d6]'],
      ['Siap diunduh', $stats['issued'], 'Tersimpan di Arsip surat', 'download-blue-16', 'bg-[#e1f1fd]'],
      ['Perlu revisi', $stats['revision'], 'Perlu Anda perbaiki', 'edit-red-16', 'bg-[#fde8e4]'],
    ];
    $rowStyles = [
      'Diverifikasi' => ['bg-[#e1f1fd]', 'doc-blue-17'],
      'Perlu revisi' => ['bg-[#fde8e4]', 'doc-red-17'],
      'Ditolak' => ['bg-[#fde8e4]', 'doc-red-17'],
      'Terbit' => ['bg-[#dff4e3]', 'doc-success-17'],
    ];
    $guide = [
      ['doc-green-19', 'bg-[#ddf3e8]', 'Pilih jenis surat', 'Sesuaikan dengan kebutuhan Anda'],
      ['edit-blue-19', 'bg-[#e1f1fd]', 'Lengkapi formulir', 'Data profil Anda terisi otomatis'],
      ['download-success-19', 'bg-[#dff4e3]', 'Unduh surat', 'Tersedia setelah BAAK menerbitkan'],
    ];
  @endphp

  <x-baak.heading :title="'Halo, ' . $firstName" description="Ajukan surat akademik dan pantau statusnya di satu tempat">
    <span class="flex items-center gap-2 rounded-[22px] bg-white px-[17px] py-[13px] text-[13px]/[18px] font-semibold shadow-baak-top">
      <x-baak.icon name="calendar-16" />{{ BaakUi::date($today, 'j F Y') }}
    </span>
  </x-baak.heading>

  <section class="relative overflow-hidden rounded-[38px] bg-[linear-gradient(90deg,#1a644c_0%,#2f8f78_48%,#8fd0f2_100%)] text-white shadow-[0_18px_36px_-10px_#1f6f543d] xl:h-[200px]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 hidden xl:block">
      <img src="{{ asset('images/baak/hero-glow.svg') }}" alt="" class="absolute -top-[300px] -right-[174px] max-w-none" />
      <img src="{{ asset('images/baak/hero-motif.svg') }}" alt="" class="absolute -top-[62px] right-[273px] max-w-none" />
    </div>

    <div class="relative flex max-w-[600px] flex-col items-start gap-1.5 px-[30px] py-6">
      <span class="rounded-xl bg-white/20 px-[11px] py-1 text-[11px]/[16px] font-semibold">Layanan surat akademik</span>
      <h2 class="text-[24px]/[32px] font-bold tracking-[-0.4px] sm:text-[29px]/[37px]">Butuh surat dari kampus?</h2>
      <p class="text-[14px]/[20px]">Pilih jenis surat, lengkapi formulir, lalu pantau prosesnya</p>
      <a href="{{ MahasiswaUi::url('/letters/create') }}"
        class="mt-1.5 inline-flex items-center gap-2 rounded-[20px] bg-white px-[18px] py-[11px] text-[13px]/[18px] font-semibold text-baak-green transition hover:bg-baak-soft">
        <x-baak.icon name="plus-green-16" />Ajukan surat
      </a>
    </div>

    <div aria-hidden="true" class="absolute top-[107px] right-[278px] hidden h-0 w-[172px] xl:block">
      <div class="relative flex h-[143px] w-[172px] -translate-y-1/2 -rotate-7 flex-col gap-2 rounded-[22px] bg-white/96 p-4 shadow-[0_12px_24px_-8px_#1f6f5440]">
        <span class="flex items-center gap-2"><x-baak.icon name="logo-28" /><i class="h-2 flex-1 rounded-full bg-[#bfe0d1]"></i></span>
        <i class="h-1.5 w-[140px] rounded-full bg-[#e2f1ea]"></i>
        <i class="h-1.5 w-[118px] rounded-full bg-[#d3e9f8]"></i>
        <i class="h-1.5 w-[128px] rounded-full bg-[#e2f1ea]"></i>
        <span class="absolute right-4 bottom-4 rounded-full bg-[linear-gradient(135deg,#1f6f54,#3f9b86)] p-2"><x-baak.icon name="check-white-16" /></span>
      </div>
    </div>

    <div class="relative mx-[30px] mb-6 flex items-center gap-3.5 rounded-[28px] border border-white/90 bg-white/62 px-[18px] py-4 text-baak-ink backdrop-blur-[18px] xl:absolute xl:top-6 xl:right-7 xl:m-0 xl:h-[152px] xl:w-[236px]">
      <div class="relative size-[92px] shrink-0">
        <x-baak.icon name="ring-track-92" />
        <svg class="absolute inset-0 -rotate-90" width="92" height="92" viewBox="0 0 92 92" fill="none" aria-hidden="true">
          <circle cx="46" cy="46" r="40.02" stroke="#1F6F54" stroke-width="11.96"
            stroke-dasharray="{{ round($circumference * $percent / 100, 2) }} {{ round($circumference, 2) }}" />
        </svg>
        <strong class="absolute inset-0 grid place-items-center text-[20px]/[26px] font-bold">{{ $percent }}%</strong>
      </div>
      <div>
        <p class="text-[17px]/[23px] font-bold">{{ $stats['issued'] }} dari {{ $total }}</p>
        <p class="mt-0.5 text-[12px]/[17px] text-baak-menu">pengajuan Anda sudah terbit</p>
      </div>
    </div>
  </section>

  <div class="grid gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($cards as [$label, $value, $hint, $icon, $color])
      <div class="flex flex-col gap-1.5 rounded-[28px] border border-white px-[18px] py-4 shadow-baak-card {{ $color }}">
        <div class="flex items-center justify-between gap-2">
          <span class="text-[13px]/[18px] font-semibold text-baak-menu">{{ $label }}</span>
          <span class="rounded-full bg-white p-[9px]"><x-baak.icon :name="$icon" /></span>
        </div>
        <strong class="text-[32px]/[38px] font-bold">{{ $value }}</strong>
        <span class="text-[12px]/[17px] text-baak-muted">{{ $hint }}</span>
      </div>
    @endforeach
  </div>

  <div class="grid items-stretch gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_330px]">
    <section class="rounded-[30px] bg-white pt-[15px] pb-2 shadow-baak-card">
      <div class="flex flex-wrap items-center justify-between gap-2 px-5">
        <div>
          <h2 class="text-[18px]/[25px] font-bold">Pengajuan saya</h2>
          <p class="mt-0.5 text-[13px]/[18px] text-baak-muted">Status terbaru surat Anda</p>
        </div>
        <a href="{{ MahasiswaUi::url('/letters') }}"
          class="inline-flex items-center gap-2 rounded-[17px] bg-baak-soft px-[13px] py-[7px] text-[12px]/[17px] font-semibold text-baak-green transition hover:bg-[#d3ecdf]">
          Lihat semua<x-baak.icon name="arrow-green-13" />
        </a>
      </div>
      <ul class="mt-2.5 px-5">
        @forelse($recentLetters as $item)
          @php
            $status = BaakUi::status($item->status);
            [$circle, $icon] = $rowStyles[$status] ?? ['bg-[#fff2d6]', 'doc-amber-17'];
          @endphp
          <li class="border-b border-[#e6f1ec] last:border-0">
            <a href="{{ MahasiswaUi::letterUrl($item->id) }}" class="flex items-center gap-3 py-[9px] hover:bg-baak-row">
              <span class="rounded-full p-[9.5px] {{ $circle }}"><x-baak.icon :name="$icon" /></span>
              <span class="min-w-0 flex-1">
                <span class="block truncate text-[14px]/[19px] font-semibold">{{ $item->title }}</span>
                <span class="block truncate text-[12px]/[17px] text-baak-muted">{{ BaakUi::reference($item) }}</span>
              </span>
              <span class="w-24 shrink-0"><x-baak.badge :label="$status" /></span>
              <span class="hidden w-[50px] shrink-0 text-[12px]/[17px] text-baak-muted sm:block">{{ BaakUi::date($item->created_at) }}</span>
              <x-baak.icon name="chevron-gray-14" />
            </a>
          </li>
        @empty
          <li class="py-10 text-center text-[13px]/[18px] text-baak-muted">Belum ada pengajuan. Mulai dari tombol Ajukan surat.</li>
        @endforelse
      </ul>
    </section>

    <section class="flex flex-col gap-3.5 rounded-[30px] bg-white px-[21px] py-[15px] shadow-baak-card">
      <div>
        <h2 class="text-[18px]/[25px] font-bold">Cara pengajuan</h2>
        <p class="mt-0.5 text-[13px]/[18px] text-baak-muted">Tiga langkah mendapatkan surat</p>
      </div>
      <ol class="flex flex-col gap-3.5">
        @foreach($guide as [$icon, $color, $title, $description])
          <li class="flex items-center gap-3">
            <span class="grid size-[42px] shrink-0 place-items-center rounded-full {{ $color }}"><x-baak.icon :name="$icon" /></span>
            <div>
              <p class="text-[14px]/[19px] font-semibold">{{ $title }}</p>
              <p class="mt-0.5 text-[12px]/[17px] text-baak-muted">{{ $description }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </section>
  </div>
@endsection
