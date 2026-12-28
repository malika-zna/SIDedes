@extends('layouts.baak', ['breadcrumb' => 'Dasbor', 'active' => 'dashboard'])

@section('content')
  @php
    use App\Support\BaakSampleData;
    use App\Support\BaakUi;

    $isPreview = BaakUi::isPreview();
    $today = $isPreview ? BaakSampleData::today() : now();
    $firstName = explode(' ', trim((auth()->user() ?? $previewUser)->name))[0];
    $total = $stats['total'];
    $maxCategory = max(1, ...array_values($categoryTotals ?: [0]));
    $cards = [
      ['Pengajuan masuk', $total, $isPreview ? 'Bulan Desember' : 'Semua pengajuan', 'inbox-soft-16', 'soft', null],
      ['Menunggu verifikasi', $stats['pending'], 'Perlu Anda tinjau', 'clock-amber-16', 'amber', BaakUi::url('/letters')],
      ['Surat terbit', $stats['issued'], 'Bisa diunduh atau diambil', 'send-success-16', 'green', BaakUi::url('/letters', ['status' => 'Terbit'])],
      ['Perlu revisi', $stats['revision'], 'Menunggu perbaikan mahasiswa', 'edit-red-16', 'red', BaakUi::url('/letters', ['status' => 'Perlu revisi'])],
    ];
  @endphp

  <x-baak.heading :title="'Halo, ' . $firstName" :description="'Ringkasan surat akademik' . ($isPreview ? ' bulan ini' : '')">
    <span class="hidden min-h-11 items-center gap-2 rounded-control border border-baak-border bg-white px-3.5 text-body font-semibold sm:flex">
      <x-baak.icon name="calendar-16" />{{ BaakUi::date($today, 'j F Y') }}
    </span>
  </x-baak.heading>

  <x-baak.hero tag="Prioritas hari ini" :title="$stats['pending'] > 0 ? $stats['pending'] . ' pengajuan perlu diverifikasi' : 'Semua pengajuan sudah ditinjau'"
    text="Periksa berkas mahasiswa sebelum menerbitkan surat akademik">
    <a href="{{ BaakUi::url('/letters') }}" class="inline-flex min-h-11 items-center gap-2 rounded-control px-5 text-body font-semibold transition active:scale-[0.97] bg-white text-baak-green hover:bg-baak-soft">
      <x-baak.icon name="inbox-green-16" />Buka antrean
    </a>
    @if($total > 0)<span class="text-body font-medium">{{ $stats['issued'] }} dari {{ $total }} pengajuan sudah terbit</span>@endif
  </x-baak.hero>

  <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
    @foreach($cards as [$label, $value, $hint, $icon, $tone, $href])
      <x-baak.stat :label="$label" :value="$value" :hint="$hint" :icon="$icon" :tone="$tone" :href="$href" />
    @endforeach
  </div>

  <div class="grid grid-cols-1 items-stretch gap-4 xl:grid-cols-4">
    <section class="min-w-0 rounded-card border border-baak-border bg-white px-4 pt-4 pb-1.5 sm:px-5 xl:col-span-3">
      <div class="mb-2 flex items-center justify-between gap-3">
        <div>
          <h2 class="text-title font-bold">Pengajuan akademik terbaru</h2>
          <p class="text-body text-baak-muted">Permohonan surat dari mahasiswa</p>
        </div>
        <x-baak.button :href="BaakUi::url('/letters')" icon-end="arrow-green-13" class="!px-3.5">Lihat semua</x-baak.button>
      </div>
      <ul>
        @forelse($recentLetters as $item)
          <x-baak.letter-row :href="BaakUi::openUrl($item)" :title="$item->title" :caption="$item->applicant_name"
            :status="BaakUi::status($item->status)" :date="BaakUi::date($item->created_at)" />
        @empty
          <li class="py-10 text-center text-body text-baak-muted">Belum ada pengajuan</li>
        @endforelse
      </ul>
    </section>

    <section class="flex flex-col gap-3.5 rounded-card border border-baak-border bg-white px-4 py-4 sm:px-5">
      <div>
        <h2 class="text-title font-bold">Jenis surat teratas</h2>
        <p class="text-body text-baak-muted">Dari {{ $total }} pengajuan{{ $isPreview ? ' bulan ini' : '' }}</p>
      </div>
      @forelse($categoryTotals as $name => $count)
        <div>
          <p class="flex justify-between gap-2 text-body text-baak-menu">
            {{ $name }}<strong class="font-semibold text-baak-ink">{{ $count }}</strong>
          </p>
          <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-baak-tile">
            <div class="h-full rounded-full bg-baak-green" style="width: {{ round($count / $maxCategory * 100, 1) }}%"></div>
          </div>
        </div>
      @empty
        <p class="text-body text-baak-muted">Belum ada pengajuan</p>
      @endforelse
    </section>
  </div>
@endsection
