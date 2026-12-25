@extends('layouts.sidedes', [
  'title' => ($letter->is_resubmitted ?? false ? 'Detail tinjauan ulang' : 'Detail tinjauan') . ' · SIDedes',
  'breadcrumb' => 'Permohonan pegawai',
])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $isResubmitted = (bool) ($letter->is_resubmitted ?? false);

    $applicantName = $letter->subject ?? $letter->applicant_name ?? 'Lina Hartati';
    $employeeId = $letter->employee_id ?? 'PGW-0147';
    $unitKerja = $letter->unit ?? 'Administrasi umum';
    $jabatan = $letter->position ?? 'Staf administrasi';
    $recipient = $letter->recipient ?? null;
    $purpose = $letter->purpose ?? 'Administrasi perbankan';
    $letterNumber = $letter->number ?? 'HRD-2026-024';

    $statusText = $letter->status === 'Menunggu Verifikasi'
      ? 'Menunggu'
      : ($letter->status ?? 'Menunggu');

    $submittedAt = $letter->created_at
      ? $letter->created_at->translatedFormat('d F Y, H.i') . ' WIB'
      : '23 Desember 2026, 08.45 WIB';

    $backUrl = $isPreview
      ? url('/preview/letters?role=HRD')
      : route('letters.index');

    $revisionUrl = $isPreview
      ? url("/preview/letters/{$letter->id}/hrd-request-revision?role=HRD")
      : route('hrd.letters.revision-form', $letter->id);

    $previewTemplateUrl = $isPreview
      ? url("/preview/letters/{$letter->id}/hrd-template-preview?role=HRD")
      : route('hrd.letters.template-preview', $letter->id);
  @endphp

  {{-- Header --}}
  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">
      SIDEDES / HRD / PERMOHONAN PEGAWAI
    </p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">
      {{ $isResubmitted ? 'Detail tinjauan ulang' : 'Detail tinjauan' }}
    </h1>
    <p class="mt-1 text-sm text-[#71717a]">
      {{ $isResubmitted
    ? 'Bandingkan penerima surat sebelum dan sesudah revisi sebelum melanjutkan ke pratinjau.'
    : 'Cocokkan data kepegawaian dan identifikasi bagian yang masih perlu dilengkapi.' }}
    </p>
  </div>

  {{-- Banner Ungu --}}
  <section
    class="mt-5 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-gradient-to-r from-[#2c1a47] via-[#341f54] to-[#412866] px-6 py-4 text-white">
    <div class="flex items-center gap-3.5">
      <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white/15">
        @include('partials.icon', ['name' => 'file', 'size' => 19])
      </span>
      <div>
        <h2 class="text-base font-bold text-white">{{ $letter->title ?? 'Surat Keterangan Kerja' }}</h2>
        <p class="text-xs text-[#d4cde0]">{{ $letterNumber }} &middot; {{ $applicantName }}</p>
      </div>
    </div>

    <div class="flex items-center gap-2">
      @if($isResubmitted)
        <span class="inline-flex rounded-full bg-[#e0e7ff] px-3 py-1 text-xs font-semibold text-[#3730a3]">
          Dikirim ulang
        </span>
      @endif
      <span class="inline-flex rounded-full bg-[#fef3c7] px-3 py-1 text-xs font-semibold text-[#92400e]">
        {{ $statusText }}
      </span>
    </div>
  </section>

  {{-- Konten 2 Kolom --}}
  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
    {{-- Kolom Kiri --}}
    <div class="space-y-5">
      @if($isResubmitted)
        {{-- Card Perbandingan Penerima Surat --}}
        <section class="rounded-xl border border-[#e5e7eb] bg-white p-6">
          <h3 class="text-base font-bold text-[#18181b]">Perbandingan penerima surat</h3>
          <p class="mt-0.5 text-xs text-[#71717a]">
            Periksa kolom Ditujukan kepada yang diperbaiki oleh {{ $applicantName }}.
          </p>

          <div class="mt-4 rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-3.5">
            <div class="flex items-center gap-2 text-xs font-semibold text-[#18181b]">
              @include('partials.icon', ['name' => 'edit', 'size' => 14])
              <span>Catatan HRD sebelumnya</span>
            </div>
            <p class="mt-1 text-xs text-[#52525b]">
              {{ $letter->note ?? 'Isi kolom Ditujukan kepada dengan nama lengkap bank penerima, lalu kirim ulang permohonan.' }}
            </p>
          </div>

          <div class="mt-4 grid grid-cols-1 gap-3.5 sm:grid-cols-2">
            <div class="rounded-xl border border-[#e5e7eb] bg-[#fafafa] p-4">
              <div class="text-[11px] font-medium text-[#71717a]">Sebelum revisi</div>
              <div class="mt-1 text-sm font-bold text-[#18181b]">Belum diisi</div>
              <p class="mt-1 text-xs text-[#71717a]">Nama bank penerima belum dicantumkan.</p>
            </div>

            <div class="rounded-xl border border-[#bbf7d0] bg-[#f0fdf4] p-4">
              <div class="text-[11px] font-medium text-[#15803d]">Sesudah revisi</div>
              <div class="mt-1 text-sm font-bold text-[#18181b]">{{ $recipient ?: 'Bank Arunika (contoh)' }}</div>
              <p class="mt-1 text-xs text-[#15803d]">Sesuai dengan penerima pada draf surat.</p>
            </div>
          </div>
        </section>
      @endif

      {{-- Card Data Pegawai --}}
      <section class="rounded-xl border border-[#e5e7eb] bg-white p-6">
        <h3 class="text-base font-bold text-[#18181b]">
          {{ $isResubmitted ? 'Data kepegawaian' : 'Tinjau data pegawai' }}
        </h3>
        @unless($isResubmitted)
          <p class="mt-0.5 text-xs text-[#71717a]">
            Periksa ringkasan data kepegawaian yang diambil dari profil pegawai.
          </p>
        @endunless

        <div class="mt-4 rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-4">
          <div class="flex items-center justify-between gap-2 border-b border-[#e5e7eb] pb-3">
            <div class="flex items-center gap-2.5">
              <span class="grid size-8 place-items-center rounded-lg bg-[#f3e8ff] text-[#6b21a8]">
                @include('partials.icon', ['name' => 'file', 'size' => 15])
              </span>
              <div>
                <div class="text-xs font-bold text-[#18181b]">Ringkasan data kepegawaian</div>
                <div class="text-[11px] text-[#71717a]">Sumber: profil kepegawaian SIDedes</div>
              </div>
            </div>
            <span class="inline-flex rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-[11px] font-semibold text-[#166534]">
              Data sesuai
            </span>
          </div>

          <dl class="mt-3.5 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <dt class="text-[11px] text-[#71717a]">Nama lengkap</dt>
              <dd class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $applicantName }}</dd>
            </div>
            <div>
              <dt class="text-[11px] text-[#71717a]">ID pegawai</dt>
              <dd class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $employeeId }}</dd>
            </div>
            <div>
              <dt class="text-[11px] text-[#71717a]">Unit kerja</dt>
              <dd class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $unitKerja }}</dd>
            </div>
            <div>
              <dt class="text-[11px] text-[#71717a]">Jabatan</dt>
              <dd class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $jabatan }}</dd>
            </div>
          </dl>
        </div>

        @unless($isResubmitted)
          <hr class="my-5 border-[#f1f5f9]" />

          <h3 class="text-base font-bold text-[#18181b]">Keperluan surat</h3>
          <p class="mt-0.5 text-xs text-[#71717a]">
            Periksa informasi yang dibutuhkan untuk menyiapkan surat.
          </p>

          <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <dt class="text-[11px] text-[#71717a]">Kategori keperluan</dt>
              <dd class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $purpose }}</dd>
            </div>
            <div>
              <dt class="text-[11px] text-[#71717a]">Ditujukan kepada</dt>
              <dd class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $recipient ?: 'Belum diisi' }}</dd>
            </div>
          </dl>

          <div class="mt-3.5">
            <div class="text-[11px] text-[#71717a]">Keterangan tambahan</div>
            <div class="mt-0.5 text-xs font-bold text-[#18181b]">
              {{ $letter->detail ?? 'Persyaratan pengajuan kredit.' }}
            </div>
          </div>

          @if(empty($recipient))
            <div class="mt-4 rounded-xl border border-[#e5e7eb] bg-[#f8fafc] p-3.5">
              <div class="flex items-center gap-2 text-xs font-bold text-[#18181b]">
                @include('partials.icon', ['name' => 'edit', 'size' => 14])
                <span>Penerima surat belum diisi</span>
              </div>
              <p class="mt-1 text-xs text-[#71717a]">
                Nama bank diperlukan agar surat dapat ditujukan kepada pihak yang tepat.
              </p>
            </div>
          @endif
        @endunless

        {{-- Action Buttons --}}
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#f1f5f9] pt-4">
          <a href="{{ $revisionUrl }}"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg px-4 text-xs font-semibold transition {{ $isResubmitted ? 'border border-[#e5e7eb] bg-white text-[#18181b] hover:bg-slate-50' : 'bg-[#d9f972] text-[#18181b] hover:bg-[#e3fc92]' }}">
            @include('partials.icon', ['name' => 'edit', 'size' => 15])
            <span>{{ $isResubmitted ? 'Minta revisi lagi' : 'Minta revisi' }}</span>
          </a>

          <a href="{{ $previewTemplateUrl }}"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg px-4 text-xs font-semibold transition {{ $isResubmitted ? 'bg-[#d9f972] text-[#18181b] hover:bg-[#e3fc92]' : 'border border-[#e5e7eb] bg-white text-[#52525b] hover:bg-slate-50' }}">
            <span aria-hidden="true">&rsaquo;</span>
            <span>{{ $isResubmitted ? 'Verifikasi & lanjut ke pratinjau' : 'Lanjut ke pratinjau' }}</span>
          </a>
        </div>
      </section>

      <div>
        <a href="{{ $backUrl }}"
          class="inline-flex min-h-9 items-center rounded-lg border border-[#e5e7eb] bg-white px-3.5 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
          Kembali ke permohonan
        </a>
      </div>
    </div>

    {{-- Kolom Kanan: Rincian Permohonan --}}
    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">
        INFORMASI PERMOHONAN
      </p>
      <h3 class="mt-1 text-base font-bold text-[#18181b]">Rincian permohonan</h3>

      <dl class="mt-4 space-y-3.5 text-xs">
        <div>
          <dt class="text-[11px] text-[#71717a]">Nomor permohonan</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $letterNumber }}</dd>
        </div>
        <div>
          <dt class="text-[11px] text-[#71717a]">Pemohon</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $applicantName }} &middot; {{ $employeeId }}</dd>
        </div>
        <div>
          <dt class="text-[11px] text-[#71717a]">Keperluan</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $purpose }}</dd>
        </div>
        <div>
          <dt class="text-[11px] text-[#71717a]">Ditujukan kepada</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $recipient ?: 'Belum diisi' }}</dd>
        </div>
        <div>
          <dt class="text-[11px] text-[#71717a]">Unit pemroses</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">HRD</dd>
        </div>
      </dl>

      <div class="mt-4 space-y-3 border-t border-[#f1f5f9] pt-4 text-xs">
        <div class="flex items-start gap-2.5">
          <span class="mt-0.5 text-[#71717a]">
            @include('partials.icon', ['name' => 'clock', 'size' => 14])
          </span>
          <div>
            <div class="font-semibold text-[#18181b]">Diajukan</div>
            <div class="text-[11px] text-[#71717a]">{{ $submittedAt }}</div>
          </div>
        </div>

        @if($isResubmitted)
          <div class="flex items-start gap-2.5">
            <span class="mt-0.5 text-[#6b21a8]">
              @include('partials.icon', ['name' => 'clock', 'size' => 14])
            </span>
            <div>
              <div class="font-semibold text-[#18181b]">Perbaikan diterima</div>
              <div class="text-[11px] text-[#71717a]">Permohonan kembali menunggu tinjauan HRD.</div>
            </div>
          </div>
        @endif
      </div>
    </aside>
  </div>
@endsection