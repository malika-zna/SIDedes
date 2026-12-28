@extends('layouts.mahasiswa', ['breadcrumb' => 'Dasbor', 'active' => 'dashboard'])

@section('content')
  @php
    use App\Support\BaakSampleData;
    use App\Support\BaakUi;
    use App\Support\MahasiswaUi;

    $today = BaakUi::isPreview() ? BaakSampleData::today() : now();
    $firstName = explode(' ', trim((auth()->user() ?? $previewUser)->name))[0];
    $total = $stats['total'];
    $revision = $stats['revision'];
    // Bila hanya satu surat yang perlu direvisi, tombol banner langsung membuka formulir perbaikannya.
    $revised = $revision === 1 ? collect($recentLetters)->firstWhere('status', 'Perlu revisi') : null;
    $cards = [
      ['Total pengajuan', $total, 'Semua waktu', 'inbox-soft-16', 'soft', MahasiswaUi::url('/letters')],
      ['Dalam proses', $stats['pending'] + $stats['processing'], 'Sedang ditangani BAAK', 'clock-amber-16', 'amber', MahasiswaUi::url('/letters', ['tab' => 'proses'])],
      ['Siap diunduh', $stats['issued'], 'Tersimpan di Arsip surat', 'download-success-18', 'green', MahasiswaUi::url('/archive')],
      ['Perlu revisi', $revision, 'Perlu Anda perbaiki', 'edit-red-16', 'red', MahasiswaUi::url('/letters', ['tab' => 'revisi'])],
    ];
    $guide = [
      ['doc-green-19', 'Pilih jenis surat', 'Sesuai kebutuhan Anda'],
      ['edit-soft-16', 'Lengkapi formulir', 'Data profil terisi otomatis'],
      ['download-green-16', 'Unduh surat', 'Tersedia setelah BAAK menerbitkan'],
    ];
  @endphp

  <x-baak.heading :title="'Halo, ' . $firstName" description="Ajukan surat akademik dan pantau statusnya di satu tempat">
    <span class="hidden min-h-11 items-center gap-2 rounded-control border border-baak-border bg-white px-3.5 text-body font-semibold sm:flex">
      <x-baak.icon name="calendar-16" />{{ BaakUi::date($today, 'j F Y') }}
    </span>
  </x-baak.heading>

  @if($revision > 0)
    <x-baak.hero urgent tag="Perlu tindakan Anda" :title="$revision . ' surat perlu diperbaiki'"
      :text="$revised ? 'BAAK meminta perbaikan pada ' . $revised->title . ', ' . BaakUi::reference($revised) : 'Surat diproses lagi setelah Anda mengirim perbaikannya'">
      <a href="{{ $revised ? MahasiswaUi::letterUrl($revised->id, 'edit') : MahasiswaUi::url('/letters', ['tab' => 'revisi']) }}" class="inline-flex min-h-11 items-center gap-2 rounded-control px-5 text-body font-semibold transition active:scale-[0.97] bg-white text-baak-green hover:bg-baak-soft">
        <x-baak.icon name="edit-green-16" />Perbaiki sekarang
      </a>
      <a href="{{ MahasiswaUi::url('/letters/create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-control px-5 text-body font-semibold transition border border-white/70 hover:bg-white/15">Ajukan surat lain</a>
    </x-baak.hero>
  @else
    <x-baak.hero tag="Layanan surat akademik" title="Butuh surat dari kampus?" text="Pilih jenis surat, lengkapi formulir, lalu pantau prosesnya">
      <a href="{{ MahasiswaUi::url('/letters/create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-control px-5 text-body font-semibold transition active:scale-[0.97] bg-white text-baak-green hover:bg-baak-soft">
        <x-baak.icon name="plus-green-16" />Ajukan surat
      </a>
      @if($total > 0)<span class="text-body font-medium">{{ $stats['issued'] }} dari {{ $total }} pengajuan sudah terbit</span>@endif
    </x-baak.hero>
  @endif

  <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
    @foreach($cards as [$label, $value, $hint, $icon, $tone, $href])
      <x-baak.stat :label="$label" :value="$value" :hint="$hint" :icon="$icon" :tone="$tone" :href="$href" />
    @endforeach
  </div>

  <div class="grid grid-cols-1 items-stretch gap-4 xl:grid-cols-4">
    <section class="min-w-0 rounded-card border border-baak-border bg-white px-4 pt-4 pb-1.5 sm:px-5 xl:col-span-3">
      <div class="mb-2 flex items-center justify-between gap-3">
        <div>
          <h2 class="text-title font-bold">Pengajuan saya</h2>
          <p class="text-body text-baak-muted">Status terbaru surat Anda</p>
        </div>
        <x-baak.button :href="MahasiswaUi::url('/letters')" icon-end="arrow-green-13" class="!px-3.5">Lihat semua</x-baak.button>
      </div>
      <ul>
        @forelse($recentLetters as $item)
          <x-baak.letter-row :href="MahasiswaUi::letterUrl($item->id)" :title="$item->title" :caption="BaakUi::reference($item)"
            :status="BaakUi::status($item->status)" :date="BaakUi::date($item->created_at)" />
        @empty
          <li class="py-10 text-center text-body text-baak-muted">Belum ada pengajuan. Mulai dari tombol Ajukan surat.</li>
        @endforelse
      </ul>
    </section>

    <section class="rounded-card border border-baak-border bg-white px-4 py-4 sm:px-5">
      <h2 class="text-title font-bold">Cara pengajuan</h2>
      <p class="text-body text-baak-muted">Tiga langkah mendapatkan surat</p>
      <ol class="mt-4 flex flex-col gap-4.5">
        @foreach($guide as [$icon, $title, $description])
          <li class="flex items-center gap-3">
            <span class="grid size-10 shrink-0 place-items-center rounded-control bg-baak-soft"><x-baak.icon :name="$icon" /></span>
            <div>
              <p class="text-body font-semibold">{{ $title }}</p>
              <p class="mt-0.5 text-note text-baak-muted">{{ $description }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </section>
  </div>
@endsection
