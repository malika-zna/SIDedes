@extends('layouts.baak', ['breadcrumb' => 'Dasbor', 'active' => 'dashboard'])

@section('content')
  @php
    use App\Support\BaakSampleData;
    use App\Support\BaakUi;

    $isPreview = BaakUi::isPreview();
    $today = $isPreview ? BaakSampleData::today() : now();
    $firstName = explode(' ', trim(($previewUser ?? auth()->user())->name))[0];
    $total = $stats['total'];
    $maxCategory = max(1, ...array_values($categoryTotals ?: [0]));
    $cards = [
      ['Pengajuan masuk', $total, 'Bulan ' . BaakUi::date($today, 'F'), 'inbox-green-16', 'bg-[#dff3e9]'],
      ['Menunggu verifikasi', $stats['pending'], 'Perlu Anda tinjau', 'clock-amber-16', 'bg-[#fff2d6]'],
      ['Surat terbit', $stats['issued'], 'Bisa diunduh atau diambil', 'send-blue-16', 'bg-[#e1f1fd]'],
      ['Perlu revisi', $stats['revision'], 'Menunggu perbaikan mahasiswa', 'edit-red-16', 'bg-[#fde8e4]'],
    ];
    $rowStyles = [
      'Perlu revisi' => ['bg-[#fde8e4]', 'doc-red-17'],
      'Ditolak' => ['bg-[#fde8e4]', 'doc-red-17'],
      'Terbit' => ['bg-[#dff4e3]', 'doc-green-17'],
    ];
  @endphp

  <x-baak.heading :title="'Halo, ' . $firstName" :description="'Ringkasan surat akademik bulan ini'">
    <span class="flex items-center gap-2 rounded-[22px] bg-white px-[17px] py-[13px] text-[13px]/[18px] font-semibold shadow-baak-top">
      <x-baak.icon name="calendar-16" />{{ BaakUi::date($today, 'j F Y') }}
    </span>
  </x-baak.heading>

  <x-baak.hero label="Prioritas hari ini" :title="$stats['pending'] > 0 ? $stats['pending'] . ' pengajuan perlu diverifikasi' : 'Semua pengajuan sudah ditinjau'"
    text="Periksa berkas mahasiswa sebelum menerbitkan surat akademik" :href="BaakUi::url('/letters')" button="Buka antrean" icon="inbox-green-16"
    :done="$stats['issued']" :total="$total" :caption="'pengajuan bulan ini sudah terbit'" />

  <div class="grid gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($cards as [$label, $value, $hint, $icon, $color])
      <div class="flex flex-col gap-1.5 rounded-[28px] px-[19px] py-[17px] shadow-baak-card {{ $color }}">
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
          <h2 class="text-[18px]/[25px] font-bold">Pengajuan akademik terbaru</h2>
          <p class="mt-0.5 text-[13px]/[18px] text-baak-muted">Permohonan surat dari mahasiswa</p>
        </div>
        <a href="{{ BaakUi::url('/letters') }}"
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
            <a href="{{ BaakUi::openUrl($item) }}" class="flex items-center gap-3 py-[9px] hover:bg-baak-row">
              <span class="rounded-full p-[9.5px] {{ $circle }}"><x-baak.icon :name="$icon" /></span>
              <span class="min-w-0 flex-1">
                <span class="block truncate text-[14px]/[19px] font-semibold">{{ $item->title }}</span>
                <span class="block truncate text-[12px]/[17px] text-baak-muted">{{ $item->applicant_name }}</span>
              </span>
              <span class="w-24 shrink-0"><x-baak.badge :label="$status" /></span>
              <span class="hidden w-[50px] shrink-0 text-[12px]/[17px] text-baak-muted sm:block">{{ BaakUi::date($item->created_at) }}</span>
              <x-baak.icon name="chevron-gray-14" />
            </a>
          </li>
        @empty
          <li class="py-10 text-center text-[13px]/[18px] text-baak-muted">Belum ada pengajuan</li>
        @endforelse
      </ul>
    </section>

    <section class="flex flex-col gap-3.5 rounded-[30px] bg-white px-[21px] py-[15px] shadow-baak-card">
      <div>
        <h2 class="text-[18px]/[25px] font-bold">Jenis surat teratas</h2>
        <p class="mt-0.5 text-[13px]/[18px] text-baak-muted">Dari {{ $total }} pengajuan bulan ini</p>
      </div>
      @forelse($categoryTotals as $name => $count)
        <div>
          <p class="flex justify-between gap-2 text-[13px]/[18px] font-medium text-baak-menu">
            {{ $name }}<strong class="font-bold text-baak-ink">{{ $count }}</strong>
          </p>
          <div class="mt-1.5 h-3 overflow-hidden rounded-full bg-[#e6f2ed]">
            <div class="h-full rounded-full bg-baak-green" style="width: {{ round($count / $maxCategory * 100, 1) }}%"></div>
          </div>
        </div>
      @empty
        <p class="text-[13px]/[18px] text-baak-muted">Belum ada pengajuan</p>
      @endforelse
    </section>
  </div>
@endsection
