@extends('layouts.sidedes', ['title' => 'Pratinjau surat dari templat · SIDedes', 'breadcrumb' => 'Permohonan pegawai'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $applicantName = $letter->subject ?? $letter->applicant_name ?? 'Lina Hartati';
    $employeeId = $letter->employee_id ?? 'PGW-0147';
    $recipient = $letter->recipient ?? 'Bank Arunika (contoh)';
    $backDetailUrl = $isPreview ? url("/preview/letters/{$letter->id}/hrd-review?role=HRD") : route('hrd.letters.review', $letter->id);
    $publishConfirmUrl = $isPreview ? url("/preview/letters/{$letter->id}/hrd-publish-confirm?role=HRD") : route('hrd.letters.publish-confirm', $letter->id);
  @endphp

  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / HRD / TEMPLAT SURAT</p>
      <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Pratinjau surat dari templat</h1>
      <p class="mt-1 text-sm text-[#71717a]">Periksa draf yang dibuat dari templat dan data permohonan yang sudah lengkap.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
      <a href="{{ $backDetailUrl }}"
        class="inline-flex min-h-10 items-center rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
        Kembali ke detail
      </a>
      <a href="{{ $publishConfirmUrl }}"
        class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
        @include('partials.icon', ['name' => 'arrow', 'size' => 15])
        <span>Lanjut ke penerbitan</span>
      </a>
    </div>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
    <!-- Kertas Pratinjau PDF -->
    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-[#f8fafc]">
      <div class="flex items-center justify-between border-b border-[#e5e7eb] bg-white px-5 py-3">
        <div class="flex items-center gap-2 text-xs font-bold text-[#18181b]">
          @include('partials.icon', ['name' => 'file', 'size' => 15])
          <span>{{ ($letter->title ?? 'Surat Keterangan Kerja') . '.pdf' }}</span>
        </div>
        <span class="rounded-md bg-[#f1f5f9] px-2.5 py-1 text-[11px] font-medium text-[#52525b]">Draf &middot; 1
          halaman</span>
      </div>

      <div class="p-6 sm:p-10">
        <div class="mx-auto max-w-xl rounded-xl border border-[#e5e7eb] bg-white p-8 shadow-xs sm:p-10">
          <span
            class="inline-block rounded-md bg-[#f3e8ff] px-2.5 py-1 text-[10px] font-bold tracking-wider text-[#6b21a8] uppercase">
            DOKUMEN CONTOH / TIDAK BERLAKU
          </span>

          <div class="mt-4 border-b border-[#e5e7eb] pb-4">
            <h2 class="text-lg font-bold text-[#18181b]">STIKes Kendedes Malang</h2>
            <p class="text-xs text-[#71717a]">Bagian Sumber Daya Manusia (HRD)</p>
          </div>

          <div class="mt-5">
            <h3 class="text-sm font-bold tracking-wide text-[#18181b] uppercase">SURAT KETERANGAN KERJA</h3>
            <p class="mt-0.5 text-xs text-[#71717a]">Referensi permohonan: {{ $letter->number ?? 'HRD-2026-024' }}</p>

            <p class="mt-4 text-xs leading-relaxed text-[#3f3f46]">
              Bagian Sumber Daya Manusia STIKes Kendedes Malang menerangkan bahwa:
            </p>

            <div class="mt-3 rounded-lg bg-[#f8fafc] p-4 text-xs">
              <dl class="grid grid-cols-[110px_1fr] gap-y-2">
                <dt class="text-[#71717a]">Nama</dt>
                <dd class="font-bold text-[#18181b]">{{ $applicantName }}</dd>
                <dt class="text-[#71717a]">ID pegawai</dt>
                <dd class="font-bold text-[#18181b]">{{ $employeeId }}</dd>
                <dt class="text-[#71717a]">Unit kerja</dt>
                <dd class="font-bold text-[#18181b]">{{ $letter->unit ?? 'Administrasi umum' }}</dd>
                <dt class="text-[#71717a]">Jabatan</dt>
                <dd class="font-bold text-[#18181b]">{{ $letter->position ?? 'Staf administrasi' }}</dd>
              </dl>
            </div>

            <p class="mt-4 text-xs leading-relaxed text-[#3f3f46]">
              Pegawai tersebut tercatat aktif bekerja di STIKes Kendedes Malang. Surat ini ditujukan kepada
              {{ $recipient }} untuk melengkapi persyaratan pengajuan kredit.
            </p>

            <p class="mt-3 text-xs leading-relaxed text-[#3f3f46]">
              Demikian surat keterangan ini dibuat untuk digunakan sebagaimana mestinya.
            </p>

            <div class="mt-6">
              <div class="text-xs font-bold text-[#18181b]">Malang, 23 Desember 2026</div>
              <div class="mt-0.5 text-xs text-[#71717a]">Bagian Sumber Daya Manusia (HRD)</div>
            </div>

            <div class="mt-8 border-t border-[#f1f5f9] pt-3 text-[10px] text-[#71717a]">
              Contoh untuk pratinjau SIDedes. Bukan surat resmi.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Panel Kanan -->
    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">TEMPLAT SURAT</p>
      <h3 class="mt-1 text-base font-bold text-[#18181b]">{{ $letter->title ?? 'Surat Keterangan Kerja' }}</h3>
      <span
        class="mt-2 inline-flex rounded-full bg-[#f3e8ff] px-2.5 py-0.5 text-xs font-semibold text-[#6b21a8]">Diverifikasi</span>

      <dl class="mt-4 space-y-3.5 text-xs">
        <div>
          <dt class="text-[#71717a]">No. permohonan</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">{{ $letter->number ?? 'HRD-2026-024' }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Pemohon</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">{{ $applicantName }} &middot; {{ $employeeId }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Data templat</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">Profil kepegawaian dan permohonan pegawai</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Tujuan setelah revisi</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">{{ $recipient }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Pemeriksaan terakhir</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">23 Desember 2026, 10.35 WIB</dd>
        </div>
      </dl>

      <div class="mt-4 rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-3">
        <div class="flex items-center gap-1.5 text-xs font-bold text-[#18181b]">
          @include('partials.icon', ['name' => 'file', 'size' => 14])
          <span>Dokumen contoh</span>
        </div>
        <p class="mt-1 text-[11px] text-[#71717a]">Draf menggunakan nama bank dan data pegawai contoh. Bukan surat resmi.
        </p>
      </div>
    </aside>
  </div>
@endsection