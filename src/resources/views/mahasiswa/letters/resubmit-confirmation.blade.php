@extends('layouts.sidedes', ['title' => 'Konfirmasi Kirim Ulang · SIDedes', 'breadcrumb' => 'Pengajuan saya'])

@section('content')
  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">PENGAJUAN SAYA / KONFIRMASI</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Konfirmasi kirim ulang</h1>
    <p class="mt-1 text-sm text-[#71717a]">Perbaikan {{ $letter->title ?? 'Surat Aktif Kuliah' }} sudah diterima dan akan diperiksa kembali oleh BAAK.</p>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
      <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-[#2c1a47] to-[#412866] px-6 py-5 text-white">
        <div class="flex items-center gap-3.5">
          <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#d9f972] text-[#18181b]">
            @include('partials.icon', ['name' => 'check', 'size' => 20])
          </span>
          <div>
            <h2 class="text-lg font-bold">Perbaikan berhasil dikirim</h2>
            <p class="text-xs text-[#d4cde0]">{{ $letter->number ?? 'AKD-2026-048' }}</p>
          </div>
        </div>
        <span class="rounded-full bg-[#fef3c7] px-3 py-1 text-xs font-semibold text-[#92400e]">Menunggu verifikasi</span>
      </div>

      <div class="p-6">
        <h3 class="text-base font-bold text-[#18181b]">Ringkasan kirim ulang</h3>
        <p class="mt-0.5 text-xs text-[#71717a]">Riwayat singkat untuk pengajuan {{ $letter->title ?? 'Surat Aktif Kuliah' }}.</p>

        <div class="mt-4 space-y-3">
          <div class="flex items-start gap-3 rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-3.5">
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-xs font-bold text-[#15803d]">✓</span>
            <div>
              <div class="text-xs font-bold text-[#18181b]">Pengajuan dikirim</div>
              <div class="mt-0.5 text-[11px] text-[#71717a]">23 Desember 2026, 09.42 WIB</div>
            </div>
          </div>

          <div class="flex items-start gap-3 rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-3.5">
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#e0e7ff] text-xs font-bold text-[#3730a3]">!</span>
            <div>
              <div class="text-xs font-bold text-[#18181b]">BAAK meminta revisi</div>
              <div class="mt-0.5 text-[11px] text-[#71717a]">23 Desember 2026, 10.15 WIB</div>
            </div>
          </div>

          <div class="flex items-center justify-between gap-3 rounded-xl border border-[#bbf7d0] bg-[#f0fdf4] p-3.5">
            <div class="flex items-start gap-3">
              <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-xs font-bold text-[#15803d]">✓</span>
              <div>
                <div class="text-xs font-bold text-[#18181b]">Perbaikan dikirim ulang</div>
                <div class="mt-0.5 text-[11px] text-[#52525b]">{{ now()->translatedFormat('d F Y, H.i') }} WIB</div>
              </div>
            </div>
            <span class="rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-[11px] font-semibold text-[#166534]">Terkirim</span>
          </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-[#f1f5f9] pt-5">
          <a href="{{ route('letters.index') }}"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
            ← Kembali ke Pengajuan saya
          </a>
          <a href="{{ route('letters.show', $letter->id ?? 1) }}"
            class="inline-flex min-h-10 items-center rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
            Lihat status pengajuan
          </a>
        </div>
      </div>
    </section>

    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">INFORMASI SURAT</p>
      <h3 class="mt-1.5 text-base font-bold text-[#18181b]">Rincian pengajuan</h3>
      <dl class="mt-4 space-y-3 text-xs">
        <div>
          <dt class="text-[#71717a]">Pemohon</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ auth()->user()?->name ?? 'Nadia Putri' }} · {{ auth()->user()?->nim ?? '23104027' }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Keperluan</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $letter->purpose ?? 'Beasiswa' }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Unit pemroses</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">BAAK</dd>
        </div>
      </dl>
    </aside>
  </div>
@endsection