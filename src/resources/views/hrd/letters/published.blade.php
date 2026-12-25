@extends('layouts.sidedes', ['title' => 'Surat berhasil diterbitkan · SIDedes', 'breadcrumb' => 'Surat terbit'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $user = auth()->user() ?? ($previewUser ?? null);
    $applicantName = $letter->subject ?? $letter->applicant_name ?? 'Lina Hartati';
    $employeeId = $letter->employee_id ?? 'PGW-0147';
    $recipient = $letter->recipient ?? 'Bank Arunika (contoh)';
    $queueUrl = $isPreview ? url('/preview/letters?role=HRD') : route('letters.index');
    $issuedListUrl = $isPreview ? url('/preview/letters?role=HRD&status=Terbit') : route('letters.index', ['status' => 'Terbit']);
    $pdfUrl = $isPreview ? url("/preview/letters/{$letter->id}/hrd-template-preview?role=HRD") : route('letters.pdf', $letter->id);
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / HRD / SURAT TERBIT</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Surat berhasil diterbitkan</h1>
    <p class="mt-1 text-sm text-[#71717a]">{{ $letter->title ?? 'Surat Keterangan Kerja' }} kini tersedia di daftar Surat
      terbit.</p>
  </div>

  <!-- Banner Ungu -->
  <section
    class="mt-5 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-gradient-to-r from-[#2c1a47] via-[#341f54] to-[#412866] px-6 py-4 text-white">
    <div class="flex items-center gap-3.5">
      <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#d9f972] text-[#18181b]">
        @include('partials.icon', ['name' => 'arrow', 'size' => 19])
      </span>
      <div>
        <h2 class="text-base font-bold text-white">{{ ($letter->title ?? 'Surat Keterangan Kerja') . ' telah terbit' }}
        </h2>
        <p class="text-xs text-[#d4cde0]">{{ $letter->number ?? 'HRD-2026-024' }} &middot; {{ $applicantName }}</p>
      </div>
    </div>
    <span class="inline-flex rounded-full bg-white px-3 py-1 text-xs font-semibold text-[#18181b]">Terbit</span>
  </section>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
    <section class="rounded-xl border border-[#e5e7eb] bg-white p-6">
      <h3 class="text-base font-bold text-[#18181b]">Bukti penerbitan</h3>
      <p class="mt-0.5 text-xs text-[#71717a]">Permohonan ini telah selesai diproses oleh HRD.</p>

      <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <div class="text-[11px] text-[#71717a]">Nomor permohonan</div>
          <div class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $letter->number ?? 'HRD-2026-024' }}</div>
        </div>
        <div>
          <div class="text-[11px] text-[#71717a]">Waktu terbit</div>
          <div class="mt-0.5 text-xs font-bold text-[#18181b]">23 Desember 2026, 10.50 WIB</div>
        </div>
        <div>
          <div class="text-[11px] text-[#71717a]">Diterbitkan oleh</div>
          <div class="mt-0.5 text-xs font-bold text-[#18181b]">{{ ($user?->name ?? 'Dimas Pratama') . ' · HRD' }}</div>
        </div>
        <div>
          <div class="text-[11px] text-[#71717a]">Templat surat</div>
          <div class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $letter->title ?? 'Surat Keterangan Kerja' }}</div>
        </div>
      </div>

      <!-- Baris File PDF -->
      <div
        class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#e5e7eb] bg-[#f8fafc] p-4">
        <div class="flex items-center gap-3">
          <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-[#15803d]">
            @include('partials.icon', ['name' => 'file', 'size' => 17])
          </span>
          <div>
            <div class="text-xs font-bold text-[#18181b]">{{ ($letter->title ?? 'Surat Keterangan Kerja') . '.pdf' }}
            </div>
            <div class="text-[11px] text-[#71717a]">Dokumen contoh &middot; 1 halaman</div>
          </div>
        </div>

        <a href="{{ $pdfUrl }}"
          class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-[#e5e7eb] bg-white px-3.5 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
          <span>&rsaquo;</span>
          <span>Lihat surat</span>
        </a>
      </div>

      <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#f1f5f9] pt-4">
        <a href="{{ $queueUrl }}"
          class="inline-flex min-h-10 items-center rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
          Kembali ke permohonan
        </a>

        <a href="{{ $issuedListUrl }}"
          class="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
          <span>&rsaquo;</span>
          <span>Buka surat terbit</span>
        </a>
      </div>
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
          <dd class="mt-0.5 font-bold text-[#18181b]">{{ $recipient }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Tanggal terbit</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">23 Desember 2026</dd>
        </div>
      </dl>
    </aside>
  </div>
@endsection