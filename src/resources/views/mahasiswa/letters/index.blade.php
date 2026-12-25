@extends('layouts.sidedes', ['title' => 'Pengajuan Saya · SIDedes', 'breadcrumb' => 'Pengajuan saya'])

@section('content')
@php
  $isPreview = isset($previewUser);
  $role = ($previewUser ?? auth()->user())?->role ?? 'MAHASISWA';

  $detailUrl = fn($id) => $isPreview
    ? url("/preview/letters/{$id}?role={$role}")
    : route('letters.show', $id);

  $dashUrl = $isPreview
    ? url("/preview/dashboard?role={$role}")
    : route('dashboard');

  $lettersIndexUrl = $isPreview
    ? url("/preview/letters?role={$role}")
    : route('letters.index');

  $badgeConfig = [
    'Menunggu' => ['bg-[#fef3c7] text-[#92400e]', 'clock', 'Menunggu verifikasi'],
    'Menunggu Verifikasi' => ['bg-[#fef3c7] text-[#92400e]', 'clock', 'Menunggu verifikasi'],
    'Diverifikasi' => ['bg-[#f3e8ff] text-[#6b21a8]', 'clock', 'Diverifikasi'],
    'Perlu revisi' => ['bg-[#e0e7ff] text-[#3730a3]', 'help', 'Perlu revisi'],
    'Terbit' => ['bg-[#dcfce7] text-[#166534]', 'check', 'Terbit'],
  ];
@endphp

@if(($previewUser ?? auth()->user())?->role === 'BAAK') @include('baak.letters.index')
@else
  <!-- Header -->
  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">LAYANAN SURAT / KONFIRMASI</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Pengajuan Saya</h1>
    <p class="mt-1 text-sm text-[#71717a]">Simpan nomor pengajuan untuk melacak surat akademik Anda.</p>
  </div>

  <!-- Stepper 3 Langkah -->
  <div class="mt-5 grid grid-cols-1 gap-3 rounded-xl border border-[#e5e7eb] bg-white p-4 sm:grid-cols-3">
    <div class="flex items-center gap-3">
      <span
        class="grid size-7 shrink-0 place-items-center rounded-full bg-[#dcfce7] text-xs font-bold text-[#15803d]">✓</span>
      <div>
        <div class="text-xs font-bold text-[#18181b]">Pilih jenis surat</div>
        <div class="text-[11px] text-[#71717a]">Tentukan surat yang dibutuhkan</div>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <span
        class="grid size-7 shrink-0 place-items-center rounded-full bg-[#dcfce7] text-xs font-bold text-[#15803d]">✓</span>
      <div>
        <div class="text-xs font-bold text-[#18181b]">Isi formulir</div>
        <div class="text-[11px] text-[#71717a]">Lengkapi data pengajuan</div>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <span
        class="grid size-7 shrink-0 place-items-center rounded-full bg-[#2c1a47] text-xs font-bold text-white">3</span>
      <div>
        <div class="text-xs font-bold text-[#18181b]">Konfirmasi</div>
        <div class="text-[11px] text-[#71717a]">Terima nomor pengajuan</div>
      </div>
    </div>
  </div>

  <!-- Konten Utama: Daftar Kartu Kiri + Panel Samping Kanan -->
  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <!-- Daftar Kartu Pengajuan -->
    <div class="space-y-4">
      @forelse($letters as $letter)
        @php
          $status = $letter->status ?? 'Menunggu verifikasi';
          [$badgeStyle, $badgeIcon, $badgeLabel] = $badgeConfig[$status] ?? ['bg-[#fef3c7] text-[#92400e]', 'clock', $status];
        @endphp

        <section class="rounded-xl border border-[#e5e7eb] bg-white p-6">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">NOMOR PENGAJUAN</p>
              <div class="mt-1 text-2xl font-bold tracking-tight text-[#18181b]">{{ $letter->number ?? 'AKD-2026-048' }}
              </div>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $badgeStyle }}">
              @include('partials.icon', ['name' => $badgeIcon, 'size' => 14]) {{ $badgeLabel }}
            </span>
          </div>

          <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <div class="text-xs text-[#71717a]">Jenis surat</div>
              <div class="mt-0.5 text-sm font-semibold text-[#18181b]">
                {{ $categories[$letter->category]['name'] ?? $letter->title ?? 'Surat Aktif Kuliah' }}
              </div>
            </div>
            <div>
              <div class="text-xs text-[#71717a]">Dikirim pada</div>
              <div class="mt-0.5 text-sm font-semibold text-[#18181b]">
                {{ $letter->created_at ? $letter->created_at->translatedFormat('d F Y, H.i') : '23 Desember 2026, 09.42' }}
                WIB
              </div>
            </div>
            <div>
              <div class="text-xs text-[#71717a]">Pemohon</div>
              <div class="mt-0.5 text-sm font-semibold text-[#18181b]">
                {{ $letter->applicant_name ?? ($previewUser ?? auth()->user())?->name ?? 'Nadia Putri' }}
              </div>
            </div>
            <div>
              <div class="text-xs text-[#71717a]">Keperluan</div>
              <div class="mt-0.5 text-sm font-semibold text-[#18181b]">{{ $letter->purpose ?? 'Beasiswa' }}</div>
            </div>
          </div>

          <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-[#f1f5f9] pt-5">
            <a href="{{ $dashUrl }}"
              class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
              ← Kembali ke dasbor
            </a>
            <a href="{{ $detailUrl($letter->id) }}"
              class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
              Lihat status pengajuan →
            </a>
          </div>
        </section>
      @empty
        <section class="rounded-xl border border-[#e5e7eb] bg-white p-8 text-center">
          <p class="text-sm font-semibold text-[#18181b]">Belum ada pengajuan surat</p>
          <p class="mt-1 text-xs text-[#71717a]">Silakan ajukan surat baru melalui menu Ajukan surat.</p>
          <a href="{{ $isPreview ? url('/preview/letters/create?role=MAHASISWA') : route('letters.create') }}"
            class="mt-4 inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
            Ajukan surat sekarang
          </a>
        </section>
      @endforelse
    </div>

    <!-- Panel Samping Kanan -->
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

      <a href="{{ $lettersIndexUrl }}"
        class="mt-5 flex min-h-10 w-full items-center justify-center gap-2 rounded-lg border border-[#e5e7eb] bg-[#f8fafc] px-3 text-xs font-semibold text-[#18181b] hover:bg-slate-100">
        @include('partials.icon', ['name' => 'clock', 'size' => 14]) Lacak di Pengajuan saya
      </a>
    </aside>
  </div>
  @endsection
@endif