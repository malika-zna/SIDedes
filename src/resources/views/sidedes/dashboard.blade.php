@extends('layouts.sidedes', ['title' => 'Dashboard · SIDedes', 'breadcrumb' => 'Dashboard'])

@section('content')
  @php
    $user = auth()->user() ?? ($previewUser ?? null);
    $role = $user->role;
    $canCreate = in_array($role, ['MAHASISWA', 'HRD'], true);
    $badgeClass = [
      'Menunggu Verifikasi' => 'bg-[#fff3dc] text-[#80500d]',
      'Diproses' => 'bg-[#eeeaff] text-[#5638a0]',
      'Terbit' => 'bg-[#e4f5ee] text-[#17634d]',
      'Ditolak' => 'bg-red-100 text-red-800',
      'Draft' => 'bg-slate-100 text-slate-700',
    ];
  @endphp

  <section class="relative isolate overflow-hidden rounded-[15px] bg-[linear-gradient(105deg,#132b47,#193958)] px-5 py-6 text-white sm:px-7 lg:px-8">
    @include('partials.banner-art')
    <div class="relative max-w-[560px]">
      <p class="mb-2 flex items-center gap-2 text-xs font-bold tracking-[.15em] text-[#f3ca83]">
        <span class="h-px w-5 bg-[#f3ca83]"></span> SISTEM INFORMASI SURAT MENYURAT
      </p>
      <h1 class="text-[clamp(1.7rem,2.7vw,2.25rem)] leading-tight font-bold tracking-[-.035em]">
        Selamat datang, {{ explode(' ', $user?->name ?? 'Tamu')[0] }}!
      </h1>
      <p class="mt-2 max-w-[385px] text-sm leading-6 text-[#d4e0ed]">
        {{ $role === 'MAHASISWA' ? 'Ajukan surat akademik, pantau status pengajuan, dan unduh surat resmi dalam satu portal.' : 'Kelola pengajuan, tinjau status, dan akses surat resmi dari satu portal.' }}
      </p>
      @if($canCreate)
        <button type="button" @click="openCreate()" class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-lg bg-[#edbc65] px-4 text-sm font-semibold text-[#17273a] hover:bg-[#f5cd86]">
          @include('partials.icon', ['name' => 'plus', 'size' => 18]) Buat Pengajuan
        </button>
      @else
        <a href="{{ route('letters.index') }}" class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-lg bg-[#edbc65] px-4 text-sm font-semibold text-[#17273a] hover:bg-[#f5cd86]">
          @include('partials.icon', ['name' => 'file', 'size' => 18]) Lihat Antrean
        </a>
      @endif
    </div>
  </section>

  <section aria-label="Ringkasan pengajuan" class="mt-5 grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
    @foreach([
      ['Total Pengajuan', $stats['total'], 'file', 'bg-[#e9f0f9] text-[#315b88]'],
      ['Menunggu Verifikasi', $stats['pending'], 'clock', 'bg-[#fff2dd] text-[#89570b]'],
      ['Sedang Diproses', $stats['processing'], 'process', 'bg-[#eeeaff] text-[#5c42a4]'],
      ['Surat Terbit', $stats['issued'], 'check', 'bg-[#e4f5ee] text-[#22745b]'],
    ] as [$label, $count, $icon, $tone])
      <div class="flex min-h-[93px] flex-wrap items-center gap-x-3 gap-y-2 rounded-xl border border-[#e1e7ee] bg-white px-3 py-3 shadow-[0_2px_5px_#1b345204] sm:px-4">
        <div class="grid size-10 shrink-0 place-items-center rounded-[10px] sm:size-11 {{ $tone }}">
          @include('partials.icon', ['name' => $icon, 'size' => 21])
        </div>
        <div>
          <div class="text-sm font-medium leading-snug text-[#4b6079]">{{ $label }}</div>
          <div class="mt-0.5 text-[26px] leading-none font-bold tracking-tight">{{ $count }}</div>
        </div>
      </div>
    @endforeach
  </section>

  <div class="mt-5 grid items-start gap-4 xl:grid-cols-[minmax(0,1fr)_274px]">
    <section class="min-w-0 rounded-xl border border-[#e1e7ee] bg-white shadow-[0_2px_5px_#1b345204]">
      <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3.5 sm:px-5">
        <div>
          <h2 class="text-lg font-bold tracking-[-.02em]">Pengajuan Terbaru</h2>
          <p class="mt-0.5 text-sm text-[#52657d]">Pantau perkembangan surat yang diajukan.</p>
        </div>
        <a href="{{ route('letters.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-[#dce3eb] bg-white px-3 text-sm font-semibold text-[#233954] hover:bg-slate-50">
          Lihat Semua @include('partials.icon', ['name' => 'arrow', 'size' => 16])
        </a>
      </div>

      <div class="divide-y divide-[#e9edf3] border-t border-[#e6ebf1]">
        @forelse($recentLetters as $letter)
          <div class="grid grid-cols-[minmax(0,1fr)_48px] items-center gap-x-2 px-4 py-2 md:min-h-[66px] md:grid-cols-[minmax(0,1.6fr)_minmax(85px,.72fr)_minmax(130px,1fr)_48px] md:px-5">
            <div class="flex min-w-0 items-center gap-2.5">
              <span class="hidden size-8 shrink-0 place-items-center rounded-lg bg-[#eef3fa] text-[#385c84] sm:grid">
                @include('partials.icon', ['name' => 'file', 'size' => 16])
              </span>
              <div class="min-w-0">
                <div class="text-sm font-semibold">{{ $categories[$letter->category]['name'] }}</div>
                <div class="truncate text-sm text-[#52657d]">{{ $letter->purpose }}</div>
              </div>
            </div>
            <div class="text-sm text-[#4b6079]">{{ $letter->created_at->translatedFormat('j M Y') }}</div>
            <div>
              <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-1 text-xs font-semibold {{ $badgeClass[$letter->status] ?? 'bg-slate-100 text-slate-700' }}">
                <span class="size-1.5 rounded-full bg-current"></span>{{ $letter->status }}
              </span>
            </div>
            <div>
              <button type="button" @click="openDetail(@js($letter))" class="grid size-11 place-items-center rounded-lg text-[#355371] hover:bg-[#edf3fa]" aria-label="Lihat detail surat">
                @include('partials.icon', ['name' => 'eye', 'size' => 18])
              </button>
            </div>
          </div>
        @empty
          <p class="p-6 text-sm text-[#52657d]">Belum ada surat untuk ditampilkan.</p>
        @endforelse
      </div>
    </section>

    <aside class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1" aria-label="Layanan cepat">
      <section class="rounded-xl border border-[#e1e7ee] bg-white p-4 shadow-[0_2px_5px_#1b345204]">
        <span class="grid size-10 place-items-center rounded-[10px] bg-[#fff1da] text-[#83520b]">
          @include('partials.icon', ['name' => 'qr', 'size' => 22])
        </span>
        <h2 class="mt-2 text-base font-bold">Validasi Surat</h2>
        <p class="mt-1 text-sm leading-5 text-[#52657d]">Cek keaslian surat resmi menggunakan kode verifikasi pada dokumen.</p>
        <button type="button" @click="openModal('validate')" class="mt-3 inline-flex min-h-11 w-full items-center justify-between rounded-lg border border-[#dce3eb] bg-white px-4 text-sm font-semibold text-[#233954] hover:bg-slate-50">
          Cek Keaslian Surat @include('partials.icon', ['name' => 'arrow', 'size' => 16])
        </button>
      </section>

      <section class="rounded-xl border border-[#e1e7ee] bg-white p-4 shadow-[0_2px_5px_#1b345204]">
        <div class="flex items-center gap-2.5">
          <span class="grid size-9 place-items-center rounded-lg bg-[#e9f0f9] text-[#315b88]">
            @include('partials.icon', ['name' => 'headset', 'size' => 19])
          </span>
          <h2 class="text-base font-bold">Butuh Bantuan?</h2>
        </div>
        <p class="mt-2 text-sm leading-5 text-[#52657d]">Panduan pengajuan dan informasi layanan BAAK.</p>
        <button type="button" @click="openModal('help')" class="mt-1 flex min-h-11 items-center gap-2 text-sm font-bold text-[#294e77] hover:underline">
          Buka Pusat Bantuan @include('partials.icon', ['name' => 'arrow', 'size' => 15])
        </button>
      </section>
    </aside>
  </div>
@endsection