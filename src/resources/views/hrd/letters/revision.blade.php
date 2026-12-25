@extends('layouts.sidedes', ['title' => 'Minta revisi · SIDedes', 'breadcrumb' => 'Permohonan pegawai'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $applicantName = $letter->subject ?? $letter->applicant_name ?? 'Lina Hartati';
    $employeeId = $letter->employee_id ?? 'PGW-0147';
    $cancelUrl = $isPreview ? url("/preview/letters/{$letter->id}/hrd-review?role=HRD") : route('hrd.letters.review', $letter->id);
    $submitUrl = $isPreview ? url('/preview/letters?role=HRD&status=Perlu+revisi') : route('hrd.letters.request-revision', $letter->id);
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / HRD / DETAIL TINJAUAN</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Minta revisi</h1>
    <p class="mt-1 text-sm text-[#71717a]">Jelaskan data apa yang perlu dilengkapi agar permohonan dapat ditinjau kembali.
    </p>
  </div>

  <!-- Banner Ungu -->
  <section
    class="mt-5 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-gradient-to-r from-[#2c1a47] via-[#341f54] to-[#412866] px-6 py-4 text-white">
    <div class="flex items-center gap-3.5">
      <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white/15">
        @include('partials.icon', ['name' => 'file', 'size' => 19])
      </span>
      <div>
        <h2 class="text-base font-bold text-white">{{ $letter->title ?? 'Surat Keterangan Kerja' }}</h2>
        <p class="text-xs text-[#d4cde0]">{{ $letter->number ?? 'HRD-2026-024' }} &middot; {{ $applicantName }}</p>
      </div>
    </div>
    <span class="inline-flex rounded-full bg-[#fef3c7] px-3 py-1 text-xs font-semibold text-[#92400e]">Menunggu</span>
  </section>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
    <section class="rounded-xl border border-[#e5e7eb] bg-white p-6">
      <h3 class="text-base font-bold text-[#18181b]">Catatan HRD</h3>
      <p class="mt-0.5 text-xs text-[#71717a]">Catatan ini akan tampil pada detail permohonan yang diterima pegawai.</p>

      <form method="{{ $isPreview ? 'GET' : 'POST' }}" action="{{ $submitUrl }}" class="mt-4 space-y-4">
        @if(!$isPreview)
          @csrf
        @endif

        <div>
          <label class="block text-xs font-semibold text-[#18181b]">Bagian yang perlu diperbaiki</label>
          <div class="relative mt-1.5">
            <input type="text" name="revision_field" value="Ditujukan kepada"
              class="min-h-10 w-full rounded-lg border border-[#e5e7eb] bg-white px-3.5 pr-10 text-xs font-medium text-[#18181b] focus:border-[#6b21a8] focus:outline-none" />
            <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[#71717a]">
              @include('partials.icon', ['name' => 'file', 'size' => 15])
            </span>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-[#18181b]">Catatan untuk pegawai <span
              class="text-red-500">*</span></label>
          <textarea name="note" rows="4" required
            class="mt-1.5 w-full rounded-lg border border-[#e5e7eb] bg-white p-3.5 text-xs leading-relaxed text-[#18181b] focus:border-[#6b21a8] focus:outline-none">Isi kolom Ditujukan kepada dengan nama lengkap bank penerima, lalu kirim ulang permohonan.</textarea>
        </div>

        <div class="rounded-xl border border-[#e5e7eb] bg-[#f8fafc] p-3.5">
          <div class="flex items-center gap-2 text-xs font-bold text-[#18181b]">
            @include('partials.icon', ['name' => 'edit', 'size' => 14])
            <span>Status berubah menjadi Perlu revisi</span>
          </div>
          <p class="mt-1 text-xs text-[#71717a]">Permohonan kembali ke antrean tinjauan setelah pegawai mengirim
            perbaikan.</p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
          <a href="{{ $cancelUrl }}"
            class="inline-flex min-h-10 items-center rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
            Batal
          </a>

          <button type="submit"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
            @include('partials.icon', ['name' => 'arrow', 'size' => 15])
            <span>Kirim permintaan revisi</span>
          </button>
        </div>
      </form>
    </section>

    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">INFORMASI PERMOHONAN</p>
      <h3 class="mt-1 text-base font-bold text-[#18181b]">Rincian permohonan</h3>

      <dl class="mt-4 space-y-3.5 text-xs">
        <div>
          <dt class="text-[#71717a]">Nomor permohonan</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">{{ $letter->number ?? 'HRD-2026-024' }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Pemohon</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">{{ $applicantName }} &middot; {{ $employeeId }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Keperluan</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">{{ $letter->purpose ?? 'Administrasi perbankan' }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Ditujukan kepada</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">{{ $letter->recipient ?: 'Belum diisi' }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Unit pemroses</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">HRD</dd>
        </div>
      </dl>

      <div class="mt-4 rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-3">
        <div class="flex items-center gap-1.5 text-xs font-bold text-[#18181b]">
          @include('partials.icon', ['name' => 'file', 'size' => 14])
          <span>Isian saat ini</span>
        </div>
        <p class="mt-1 text-[11px] text-[#71717a]">Nama bank belum diisi.</p>
      </div>
    </aside>
  </div>
@endsection