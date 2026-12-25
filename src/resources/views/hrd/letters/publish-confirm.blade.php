@extends('layouts.sidedes', ['title' => 'Konfirmasi penerbitan · SIDedes', 'breadcrumb' => 'Permohonan pegawai'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $applicantName = $letter->subject ?? $letter->applicant_name ?? 'Lina Hartati';
    $employeeId = $letter->employee_id ?? 'PGW-0147';
    $recipient = $letter->recipient ?? 'Bank Arunika (contoh)';
    $backPreviewUrl = $isPreview ? url("/preview/letters/{$letter->id}/hrd-template-preview?role=HRD") : route('hrd.letters.template-preview', $letter->id);
    $publishActionUrl = $isPreview ? url("/preview/letters/{$letter->id}/hrd-published?role=HRD") : route('hrd.letters.publish', $letter->id);
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / HRD / PENERBITAN SURAT</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Konfirmasi penerbitan</h1>
    <p class="mt-1 text-sm text-[#71717a]">Periksa sekali lagi sebelum menerbitkan surat untuk pegawai.</p>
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
    <span class="inline-flex rounded-full bg-white px-3 py-1 text-xs font-semibold text-[#18181b]">Diverifikasi</span>
  </section>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
    <section class="rounded-xl border border-[#e5e7eb] bg-white p-6">
      <h3 class="text-base font-bold text-[#18181b]">Terbitkan {{ $letter->title ?? 'Surat Keterangan Kerja' }}?</h3>
      <p class="mt-0.5 text-xs text-[#71717a]">Surat akan diterbitkan untuk {{ $applicantName }} dari permohonan
        {{ $letter->number ?? 'HRD-2026-024' }}.</p>

      <div class="mt-4 divide-y divide-[#f1f5f9] rounded-xl border border-[#e5e7eb] bg-[#fafafa]">
        <div class="flex items-center gap-3 p-4">
          <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-[#15803d]">
            @include('partials.icon', ['name' => 'file', 'size' => 15])
          </span>
          <div>
            <div class="text-xs font-bold text-[#18181b]">Data pegawai telah diverifikasi</div>
            <div class="text-[11px] text-[#71717a]">{{ $applicantName }} &middot; {{ $employeeId }} &middot;
              {{ $letter->unit ?? 'Administrasi umum' }}</div>
          </div>
        </div>

        <div class="flex items-center gap-3 p-4">
          <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-[#15803d]">
            @include('partials.icon', ['name' => 'file', 'size' => 15])
          </span>
          <div>
            <div class="text-xs font-bold text-[#18181b]">Penerima surat telah dilengkapi</div>
            <div class="text-[11px] text-[#71717a]">{{ $recipient }}</div>
          </div>
        </div>

        <div class="flex items-center gap-3 p-4">
          <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[#f3e8ff] text-[#6b21a8]">
            @include('partials.icon', ['name' => 'file', 'size' => 15])
          </span>
          <div>
            <div class="text-xs font-bold text-[#18181b]">Draf dari templat sudah siap</div>
            <div class="text-[11px] text-[#71717a]">{{ ($letter->title ?? 'Surat Keterangan Kerja') . '.pdf' }} &middot; 1
              halaman</div>
          </div>
        </div>
      </div>

      <div class="mt-4 rounded-xl border border-[#e5e7eb] bg-[#f8fafc] p-3.5">
        <div class="flex items-center gap-2 text-xs font-bold text-[#18181b]">
          @include('partials.icon', ['name' => 'arrow', 'size' => 14])
          <span>Setelah diterbitkan</span>
        </div>
        <p class="mt-1 text-xs text-[#71717a]">Status menjadi Terbit dan PDF dapat diakses dari Surat terbit.</p>
      </div>

      <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#f1f5f9] pt-4">
        <a href="{{ $backPreviewUrl }}"
          class="inline-flex min-h-10 items-center rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
          Kembali ke pratinjau
        </a>

        <form method="{{ $isPreview ? 'GET' : 'POST' }}" action="{{ $publishActionUrl }}">
          @if(!$isPreview)
            @csrf
          @endif
          <button type="submit"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
            @include('partials.icon', ['name' => 'arrow', 'size' => 15])
            <span>Ya, terbitkan surat</span>
          </button>
        </form>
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
          <dt class="text-[#71717a]">Unit pemroses</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">HRD</dd>
        </div>
      </dl>
    </aside>
  </div>
@endsection