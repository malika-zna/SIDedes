@extends('layouts.sidedes', ['title' => 'Konfirmasi Pengajuan · SIDedes', 'breadcrumb' => 'Pengajuan saya'])

@section('content')
  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">LAYANAN SURAT / KONFIRMASI</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Konfirmasi pengajuan</h1>
    <p class="mt-1 text-sm text-[#71717a]">Simpan nomor pengajuan untuk melacak {{ $letter->title ?? 'Surat Aktif Kuliah' }} Anda.</p>
  </div>

  <!-- Stepper 3 Langkah Selesai -->
  <div class="mt-5 grid grid-cols-1 gap-3 rounded-xl border border-[#e5e7eb] bg-white p-4 sm:grid-cols-3">
    <div class="flex items-center gap-3">
      <span class="grid size-7 shrink-0 place-items-center rounded-full bg-[#dcfce7] text-xs font-bold text-[#15803d]">✓</span>
      <div>
        <div class="text-xs font-bold text-[#18181b]">Pilih jenis surat</div>
        <div class="text-[11px] text-[#71717a]">Tentukan surat yang dibutuhkan</div>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <span class="grid size-7 shrink-0 place-items-center rounded-full bg-[#dcfce7] text-xs font-bold text-[#15803d]">✓</span>
      <div>
        <div class="text-xs font-bold text-[#18181b]">Isi formulir</div>
        <div class="text-[11px] text-[#71717a]">Lengkapi data pengajuan</div>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <span class="grid size-7 shrink-0 place-items-center rounded-full bg-[#2c1a47] text-xs font-bold text-white">3</span>
      <div>
        <div class="text-xs font-bold text-[#18181b]">Konfirmasi</div>
        <div class="text-[11px] text-[#71717a]">Terima nomor pengajuan</div>
      </div>
    </div>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
      <!-- Banner Ungu -->
      <div class="flex items-center gap-4 bg-gradient-to-r from-[#2c1a47] to-[#412866] px-6 py-5 text-white">
        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#d9f972] text-[#18181b]">
          @include('partials.icon', ['name' => 'check', 'size' => 20])
        </span>
        <div>
          <h2 class="text-lg font-bold">Pengajuan berhasil dikirim</h2>
          <p class="text-xs text-[#d4cde0]">BAAK telah menerima pengajuan {{ $letter->title ?? 'Surat Aktif Kuliah' }} Anda.</p>
        </div>
      </div>

      <div class="p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#f1f5f9] pb-5">
          <div>
            <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">NOMOR PENGAJUAN</p>
            <div class="mt-1 text-2xl font-bold tracking-tight text-[#18181b]">{{ $letter->number ?? 'AKD-2026-048' }}</div>
          </div>
          <span class="inline-flex items-center gap-1.5 rounded-full bg-[#fef3c7] px-3 py-1 text-xs font-semibold text-[#92400e]">
            @include('partials.icon', ['name' => 'clock', 'size' => 14]) Menunggu verifikasi
          </span>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <div class="text-xs text-[#71717a]">Jenis surat</div>
            <div class="mt-0.5 text-sm font-semibold text-[#18181b]">{{ $letter->title ?? 'Surat Aktif Kuliah' }}</div>
          </div>
          <div>
            <div class="text-xs text-[#71717a]">Dikirim pada</div>
            <div class="mt-0.5 text-sm font-semibold text-[#18181b]">{{ $letter->created_at?->translatedFormat('d F Y, H.i') ?? '23 Desember 2026, 09.42' }} WIB</div>
          </div>
          <div>
            <div class="text-xs text-[#71717a]">Pemohon</div>
            <div class="mt-0.5 text-sm font-semibold text-[#18181b]">{{ auth()->user()?->name ?? 'Nadia Putri' }}</div>
          </div>
          <div>
            <div class="text-xs text-[#71717a]">Keperluan</div>
            <div class="mt-0.5 text-sm font-semibold text-[#18181b]">{{ $letter->purpose ?? 'Beasiswa' }}</div>
          </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-[#f1f5f9] pt-5">
          <a href="{{ route('dashboard') }}"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
            ← Kembali ke dasbor
          </a>
          <a href="{{ route('letters.show', $letter->id ?? 1) }}"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
            Lihat status pengajuan →
          </a>
        </div>
      </div>
    </section>

    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">SETELAH PENGAJUAN</p>
      <h3 class="mt-1.5 text-base font-bold text-[#18181b]">Apa selanjutnya?</h3>

      <div class="mt-4 space-y-3.5">
        <div class="flex items-start gap-2.5">
          <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#f3e8ff] text-[#6b21a8]">
            @include('partials.icon', ['name' => 'shield', 'size' => 14])
          </span>
          <div>
            <div class="text-xs font-semibold text-[#18181b]">BAAK memeriksa pengajuan</div>
            <p class="mt-0.5 text-xs text-[#71717a]">Pantau jika ada data yang harus diperbaiki.</p>
          </div>
        </div>

        <div class="flex items-start gap-2.5">
          <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-[#15803d]">
            @include('partials.icon', ['name' => 'check', 'size' => 14])
          </span>
          <div>
            <div class="text-xs font-semibold text-[#18181b]">Unduh surat setelah terbit</div>
            <p class="mt-0.5 text-xs text-[#71717a]">Surat dapat diunduh dari detail pengajuan setelah diterbitkan.</p>
          </div>
        </div>
      </div>

      <a href="{{ route('letters.index') }}"
        class="mt-5 flex min-h-10 w-full items-center justify-center gap-2 rounded-lg border border-[#e5e7eb] bg-[#f8fafc] px-3 text-xs font-semibold text-[#18181b] hover:bg-slate-100">
        @include('partials.icon', ['name' => 'clock', 'size' => 14]) Lacak di Pengajuan saya
      </a>
    </aside>
  </div>
@endsection