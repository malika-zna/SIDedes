@extends('layouts.sidedes', ['title' => 'Status Pengajuan · SIDedes', 'breadcrumb' => 'Pengajuan saya'])

@section('content')
  @php
    $status = $letter->status ?? 'Menunggu Verifikasi';
    $isRevision = in_array($status, ['Perlu revisi', 'Revisi']);
    $isIssued = in_array($status, ['Terbit', 'Selesai']);
    $letterTitle = $letter->title ?? 'Surat Aktif Kuliah';
    $letterId = $letter->id ?? 1;
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">PENGAJUAN SAYA / DETAIL PENGAJUAN</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Status pengajuan</h1>
    <p class="mt-1 text-sm text-[#71717a]">
      @if ($isRevision)
        Tinjau catatan BAAK dan perbaiki pengajuan {{ $letterTitle }} Anda.
      @elseif ($isIssued)
        {{ $letterTitle }} sudah diterbitkan dan siap diunduh.
      @else
        Pantau proses verifikasi dan penerbitan {{ $letterTitle }} Anda.
      @endif
    </p>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
      <!-- Header Banner Surat -->
      <div
        class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-[#2c1a47] to-[#412866] px-6 py-5 text-white">
        <div class="flex items-center gap-3.5">
          <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white/15 text-white">
            @include('partials.icon', ['name' => 'file', 'size' => 19])
          </span>
          <div>
            <h2 class="text-lg font-bold">{{ $letterTitle }}</h2>
            <p class="text-xs text-[#d4cde0]">{{ $letter->number ?? 'AKD-2026-048' }}</p>
          </div>
        </div>

        @if ($isIssued)
          <span
            class="inline-flex items-center gap-1.5 rounded-full bg-[#dcfce7] px-3 py-1 text-xs font-semibold text-[#166534]">
            ✓ Terbit
          </span>
        @elseif ($isRevision)
          <span
            class="inline-flex items-center gap-1.5 rounded-full bg-[#e0e7ff] px-3 py-1 text-xs font-semibold text-[#3730a3]">
            @include('partials.icon', ['name' => 'help', 'size' => 14]) Perlu revisi
          </span>
        @else
          <span
            class="inline-flex items-center gap-1.5 rounded-full bg-[#fef3c7] px-3 py-1 text-xs font-semibold text-[#92400e]">
            @include('partials.icon', ['name' => 'clock', 'size' => 14]) Menunggu verifikasi
          </span>
        @endif
      </div>

      <div class="p-6">
        <h3 class="text-base font-bold text-[#18181b]">Riwayat status</h3>
        <p class="mt-0.5 text-xs text-[#71717a]">Tahapan pengajuan ditampilkan hingga surat diterbitkan.</p>

        <!-- Timeline Riwayat -->
        <div class="mt-4 space-y-3">
          <!-- Step 1: Pengajuan dikirim -->
          <div class="flex items-start gap-3 rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-3.5">
            <span
              class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-xs font-bold text-[#15803d]">✓</span>
            <div>
              <div class="text-xs font-bold text-[#18181b]">Pengajuan dikirim</div>
              <div class="mt-0.5 text-[11px] text-[#71717a]">
                {{ $letter->created_at?->translatedFormat('d F Y, H.i') ?? '23 Desember 2026, 09.42' }} WIB
              </div>
            </div>
          </div>

          @if ($isRevision)
            <!-- Step Revisi -->
            <div class="flex items-start gap-3 rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-3.5">
              <span
                class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-xs font-bold text-[#15803d]">✓</span>
              <div>
                <div class="text-xs font-bold text-[#18181b]">Pengajuan diperiksa BAAK</div>
                <div class="mt-0.5 text-[11px] text-[#71717a]">23 Desember 2026, 10.12 WIB</div>
              </div>
            </div>

            <div class="flex items-center justify-between gap-3 rounded-xl border border-[#c7d2fe] bg-[#eef2ff] p-3.5">
              <div class="flex items-start gap-3">
                <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#e0e7ff] text-[#3730a3]">
                  @include('partials.icon', ['name' => 'help', 'size' => 14])
                </span>
                <div>
                  <div class="text-xs font-bold text-[#18181b]">BAAK meminta revisi</div>
                  <div class="mt-0.5 text-[11px] text-[#52525b]">23 Desember 2026, 10.15 WIB</div>
                </div>
              </div>
              <span class="rounded-full bg-[#e0e7ff] px-2.5 py-0.5 text-[11px] font-semibold text-[#3730a3]">
                Status saat ini
              </span>
            </div>

            <!-- Kotak Catatan BAAK & Tombol Perbaiki -->
            <div
              class="mt-4 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-[#e5e7eb] bg-[#f8fafc] p-4">
              <div class="max-w-lg">
                <div class="text-xs font-bold text-[#18181b]">Catatan BAAK</div>
                <p class="mt-0.5 text-xs text-[#52525b]">
                  {{ $letter->note ?? 'Tambahkan nama program beasiswa dan batas pengumpulan pada kolom Keterangan tambahan, lalu kirim ulang pengajuan.' }}
                </p>
              </div>
              <a href="{{ route('letters.edit', $letterId) }}"
                class="inline-flex min-h-10 items-center rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
                Perbaiki pengajuan
              </a>
            </div>
          @elseif ($isIssued)
            <!-- Step Terbit -->
            <div class="flex items-start gap-3 rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-3.5">
              <span
                class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-xs font-bold text-[#15803d]">✓</span>
              <div>
                <div class="text-xs font-bold text-[#18181b]">Pengajuan diperiksa BAAK</div>
                <div class="mt-0.5 text-[11px] text-[#71717a]">23 Desember 2026, 11.18 WIB</div>
              </div>
            </div>

            <div class="flex items-center justify-between gap-3 rounded-xl border border-[#bbf7d0] bg-[#f0fdf4] p-3.5">
              <div class="flex items-start gap-3">
                <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-[#15803d]">
                  @include('partials.icon', ['name' => 'check', 'size' => 14])
                </span>
                <div>
                  <div class="text-xs font-bold text-[#18181b]">Surat diterbitkan</div>
                  <div class="mt-0.5 text-[11px] text-[#52525b]">23 Desember 2026, 11.30 WIB</div>
                </div>
              </div>
              <span class="rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-[11px] font-semibold text-[#166534]">
                Status saat ini
              </span>
            </div>

            <!-- Kotak Unduh Surat -->
            <div
              class="mt-4 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-[#bbf7d0] bg-[#f0fdf4]/70 p-4">
              <div>
                <div class="text-xs font-bold text-[#18181b]">{{ $letterTitle }}.pdf</div>
                <p class="mt-0.5 text-xs text-[#52525b]">
                  Dokumen sudah diterbitkan oleh BAAK dan siap diunduh dalam format PDF.
                </p>
              </div>
              <div class="flex items-center gap-2">
                <a href="{{ route('letters.preview', $letterId) }}"
                  class="inline-flex min-h-10 items-center rounded-lg border border-[#e5e7eb] bg-white px-3.5 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
                  Pratinjau
                </a>
                <a href="{{ route('letters.download', $letterId) }}"
                  class="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
                  Unduh surat
                </a>
              </div>
            </div>
          @else
            <!-- Step Menunggu Verifikasi -->
            <div class="flex items-center justify-between gap-3 rounded-xl border border-[#fde68a] bg-[#fffbeb] p-3.5">
              <div class="flex items-start gap-3">
                <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#fef3c7] text-[#b45309]">
                  @include('partials.icon', ['name' => 'clock', 'size' => 14])
                </span>
                <div>
                  <div class="text-xs font-bold text-[#18181b]">Menunggu verifikasi BAAK</div>
                  <div class="mt-0.5 text-[11px] text-[#52525b]">Pengajuan masuk antrean pemeriksaan.</div>
                </div>
              </div>
              <span class="rounded-full bg-[#fef3c7] px-2.5 py-0.5 text-[11px] font-semibold text-[#92400e]">
                Status saat ini
              </span>
            </div>

            <div class="flex items-start gap-3 rounded-xl border border-[#f1f5f9] bg-white p-3.5 opacity-60">
              <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-slate-100 text-[#71717a]">
                @include('partials.icon', ['name' => 'file', 'size' => 14])
              </span>
              <div>
                <div class="text-xs font-bold text-[#18181b]">Surat diterbitkan</div>
                <div class="mt-0.5 text-[11px] text-[#71717a]">Surat akan tersedia untuk diunduh setelah diterbitkan.</div>
              </div>
            </div>
          @endif
        </div>

        <div class="mt-6 border-t border-[#f1f5f9] pt-5">
          <a href="{{ route('letters.index') }}"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
            ← Kembali ke Pengajuan saya
          </a>
        </div>
      </div>
    </section>

    <!-- Panel Samping Rincian Pengajuan -->
    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">INFORMASI SURAT</p>
      <h2 class="mt-1 text-base font-bold text-[#18181b]">Rincian pengajuan</h2>

      <dl class="mt-4 divide-y divide-[#f1f5f9] text-xs">
        <div class="py-3 first:pt-0">
          <dt class="text-[#71717a]">Pemohon</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">
            {{ auth()->user()?->name ?? 'Nadia Putri' }} · {{ auth()->user()?->nim ?? '23104027' }}
          </dd>
        </div>

        <div class="py-3">
          <dt class="text-[#71717a]">Keperluan</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $letter->purpose ?? 'Beasiswa' }}</dd>
        </div>

        <div class="py-3">
          <dt class="text-[#71717a]">Ditujukan kepada</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $letter->recipient ?? 'Panitia Seleksi Beasiswa' }}</dd>
        </div>

        <div class="py-3">
          <dt class="text-[#71717a]">Unit pemroses</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">BAAK</dd>
        </div>

        @if ($isIssued)
          <div class="py-3 last:pb-0">
            <dt class="text-[#71717a]">Tanggal terbit</dt>
            <dd class="mt-0.5 font-semibold text-[#18181b]">
              {{ $letter->issued_at?->translatedFormat('d F Y') ?? '23 Desember 2026' }}
            </dd>
          </div>
        @endif
      </dl>
    </aside>
  </div>
@endsection