@props(['title', 'description', 'letters', 'href', 'subtitle' => 'applicant_name', 'empty' => 'Belum ada pengajuan'])
{{-- Daftar surat terbaru di dasbor --}}
@php
  use App\Support\BaakUi;
  $styles = [
    'Perlu revisi' => ['bg-[#fde8e4]', 'doc-red-17'], 'Ditolak' => ['bg-[#fde8e4]', 'doc-red-17'],
    'Terbit' => ['bg-[#dff4e3]', 'doc-green-17'], 'Diverifikasi' => ['bg-[#e1f1fd]', 'doc-blue-17'],
  ];
@endphp
<section class="rounded-[30px] bg-white pt-[15px] pb-2 shadow-baak-card">
  <div class="flex flex-wrap items-center justify-between gap-2 px-5">
    <div>
      <h2 class="text-[18px]/[25px] font-bold">{{ $title }}</h2>
      <p class="mt-0.5 text-[13px]/[18px] text-baak-muted">{{ $description }}</p>
    </div>
    <a href="{{ $href }}" class="inline-flex items-center gap-2 rounded-[17px] bg-baak-soft px-[13px] py-[7px] text-[12px]/[17px] font-semibold text-baak-green transition hover:bg-[#d3ecdf]">
      Lihat semua<x-baak.icon name="arrow-green-13" />
    </a>
  </div>
  <ul class="mt-2.5 px-5">
    @forelse($letters as $item)
      @php
        $status = BaakUi::status($item->status);
        [$circle, $icon] = $styles[$status] ?? ['bg-[#fff2d6]', 'doc-amber-17'];
      @endphp
      <li class="border-b border-[#e6f1ec] last:border-0">
        <a href="{{ BaakUi::openUrl($item) }}" class="flex items-center gap-3 py-[9px] hover:bg-baak-row">
          <span class="rounded-full p-[9.5px] {{ $circle }}"><x-baak.icon :name="$icon" /></span>
          <span class="min-w-0 flex-1">
            <span class="block truncate text-[14px]/[19px] font-semibold">{{ $item->title }}</span>
            <span class="block truncate text-[12px]/[17px] text-baak-muted">{{ $subtitle === 'ref' ? BaakUi::reference($item) : $item->applicant_name }}</span>
          </span>
          <span class="shrink-0 sm:w-24"><x-baak.badge :label="$status" /></span>
          <span class="hidden w-[50px] shrink-0 text-[12px]/[17px] text-baak-muted sm:block">{{ BaakUi::date($item->created_at) }}</span>
          <x-baak.icon name="chevron-gray-14" />
        </a>
      </li>
    @empty
      <li class="py-10 text-center text-[13px]/[18px] text-baak-muted">{{ $empty }}</li>
    @endforelse
  </ul>
</section>
