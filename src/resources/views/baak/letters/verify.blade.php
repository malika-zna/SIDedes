@extends('layouts.sidedes', ['title' => 'Detail Verifikasi · SIDedes', 'breadcrumb' => 'Antrean verifikasi'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $id = $letter->id ?? '01941234-5678-7000-8000-000000000001';
    $isResubmitted = !empty($letter->is_resubmitted) || request()->boolean('resubmitted');

    $backUrl = $isPreview ? url('/preview/letters?role=BAAK') : route('letters.index');
    $revisionUrl = $isPreview
      ? url("/preview/letters/{$id}/request-revision?role=BAAK")
      : route('baak.letters.revision-form', $id);
    $previewUrl = $isPreview
      ? url("/preview/letters/{$id}/template-preview?role=BAAK")
      : route('baak.letters.template-preview', $id);

    $applicantName = $letter->applicant_name ?? 'Nadia Putri';
    $applicantNim = $letter->applicant_nim ?? '23104027';
    $letterNumber = $letter->number ?? 'AKD-2026-048';
    $purpose = $letter->purpose ?? 'Beasiswa';
    $recipient = $letter->recipient ?? 'Panitia Seleksi Beasiswa';
    $detail = $letter->detail ?? 'Persyaratan administrasi pendaftaran beasiswa.';
    $previousDetail = $letter->previous_detail ?? $detail;
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-wider uppercase text-purple-800">
      SIDEDES / BAAK / ANTREAN VERIFIKASI
    </p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-zinc-900">Detail verifikasi</h1>
    <p class="mt-1 text-sm text-zinc-500">
      {{ $isResubmitted
    ? 'Bandingkan keterangan sebelum dan sesudah revisi, lalu tentukan hasil pemeriksaan.'
    : 'Cocokkan data mahasiswa dan keperluan surat sebelum memilih tindakan.' }}
    </p>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <div>
      <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        {{-- Header Ungu --}}
        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 text-white"
          style="background: linear-gradient(90deg, #2c1a47 0%, #412866 100%);">
          <div class="flex items-center gap-3.5">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white/15">
              @include('partials.icon', ['name' => 'file', 'size' => 19])
            </span>
            <div>
              <h2 class="text-lg font-bold">{{ $letter->title ?? 'Surat Aktif Kuliah' }}</h2>
              <p class="text-xs text-purple-200">
                {{ $letterNumber }} · {{ $applicantName }}
              </p>
            </div>
          </div>

          <div class="flex items-center gap-2">
            @if ($isResubmitted)
              <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-800">
                Dikirim ulang
              </span>
            @endif
            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
              {{ $letter->status ?? 'Menunggu' }}
            </span>
          </div>
        </div>

        <div class="p-6">
          @if ($isResubmitted)
            {{-- Perbandingan Sebelum & Sesudah Revisi --}}
            <h3 class="text-base font-bold text-zinc-900">Perbandingan keterangan tambahan</h3>
            <p class="mt-0.5 text-xs text-zinc-500">
              Periksa apakah informasi yang diminta BAAK sudah ditambahkan.
            </p>

            <div class="mt-3 rounded-xl border border-indigo-200 bg-indigo-50 p-3.5 text-xs text-indigo-800">
              <div class="font-bold">Catatan BAAK sebelumnya</div>
              <p class="mt-0.5">
                {{ $letter->note ?? 'Tambahkan nama program beasiswa dan batas pengumpulan pada kolom Keterangan tambahan, lalu kirim ulang pengajuan.' }}
              </p>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <div class="text-xs font-bold text-zinc-700">Sebelum revisi</div>
                <p class="mt-2 text-xs text-zinc-800">{{ $previousDetail }}</p>
                <p class="mt-2 text-[11px] text-zinc-400">
                  Belum mencantumkan nama program dan batas pengumpulan.
                </p>
              </div>

              <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                <div class="flex items-center justify-between">
                  <span class="text-xs font-bold text-zinc-900">Sesudah revisi</span>
                  <span class="rounded bg-green-100 px-2 py-0.5 text-[10px] font-semibold text-green-800">
                    Diperbarui
                  </span>
                </div>
                <p class="mt-2 text-xs text-zinc-800">{{ $detail }}</p>
                <p class="mt-1.5 text-xs font-semibold text-green-800">
                  Program beasiswa: Beasiswa Prestasi Kendedes 2027<br>
                  Batas pengumpulan: 30 Desember 2026
                </p>
              </div>
            </div>

            <div class="mt-6 border-t border-slate-100 pt-5">
              <h3 class="text-base font-bold text-zinc-900">Data akademik terverifikasi</h3>
            </div>
          @else
            {{-- Tinjau Berkas Normal --}}
            <h3 class="text-base font-bold text-zinc-900">Tinjau berkas</h3>
            <p class="mt-0.5 text-xs text-zinc-500">
              Periksa ringkasan data akademik yang diambil dari profil mahasiswa.
            </p>
          @endif

          {{-- Ringkasan Data Akademik --}}
          <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
            <div class="flex items-center justify-between border-b border-slate-200/70 pb-3">
              <div class="flex items-center gap-2.5">
                <span class="grid size-8 place-items-center rounded-lg bg-purple-100 text-purple-800">
                  @include('partials.icon', ['name' => 'file', 'size' => 15])
                </span>
                <div>
                  <div class="text-xs font-bold text-zinc-900">Ringkasan data akademik</div>
                  <div class="text-[11px] text-zinc-500">Sumber: profil mahasiswa SIDedes</div>
                </div>
              </div>
              <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-[11px] font-semibold text-green-800">
                Data sesuai
              </span>
            </div>

            <dl class="mt-3.5 grid grid-cols-2 gap-4 text-xs">
              <div>
                <dt class="text-zinc-500">Nama lengkap</dt>
                <dd class="mt-0.5 font-semibold text-zinc-900">{{ $applicantName }}</dd>
              </div>
              <div>
                <dt class="text-zinc-500">NIM</dt>
                <dd class="mt-0.5 font-semibold text-zinc-900">{{ $applicantNim }}</dd>
              </div>
              <div>
                <dt class="text-zinc-500">Program studi</dt>
                <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->study_program ?? 'S1 Keperawatan' }}</dd>
              </div>
              <div>
                <dt class="text-zinc-500">Semester</dt>
                <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->semester ?? '7' }}</dd>
              </div>
            </dl>
          </div>

          @if (!$isResubmitted)
            <div class="mt-6 border-t border-slate-100 pt-5">
              <h3 class="text-base font-bold text-zinc-900">Keperluan surat</h3>
              <p class="mt-0.5 text-xs text-zinc-500">
                Periksa informasi yang dibutuhkan untuk menyiapkan surat.
              </p>

              <dl class="mt-4 grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                <div>
                  <dt class="text-zinc-500">Kategori keperluan</dt>
                  <dd class="mt-0.5 font-semibold text-zinc-900">{{ $purpose }}</dd>
                </div>
                <div>
                  <dt class="text-zinc-500">Ditujukan kepada</dt>
                  <dd class="mt-0.5 font-semibold text-zinc-900">{{ $recipient }}</dd>
                </div>
              </dl>

              <div class="mt-4 text-xs">
                <div class="text-zinc-500">Keterangan tambahan</div>
                <div class="mt-0.5 font-semibold text-zinc-900">{{ $detail }}</div>
              </div>

              <div class="mt-4 rounded-xl border border-indigo-200 bg-indigo-50 p-3.5 text-xs text-indigo-800">
                <div class="font-bold">Keterangan belum lengkap</div>
                <p class="mt-0.5">Nama program beasiswa dan batas pengumpulan belum dicantumkan.</p>
              </div>
            </div>
          @endif

          {{-- Tombol Aksi --}}
          <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
            <a href="{{ $revisionUrl }}" @class([
              'inline-flex min-h-10 items-center gap-2 rounded-lg border px-4 text-xs font-semibold text-zinc-900 transition hover:opacity-90',
              'border-slate-200 bg-white' => $isResubmitted,
              'border-transparent bg-[#d9f972]' => !$isResubmitted,
            ])>
              @include('partials.icon', ['name' => 'edit', 'size' => 14])
              <span>{{ $isResubmitted ? 'Minta revisi lagi' : 'Minta revisi' }}</span>
            </a>

            <a href="{{ $previewUrl }}" @class([
              'inline-flex min-h-10 items-center gap-2 rounded-lg border px-4 text-xs font-semibold text-zinc-900 transition hover:opacity-90',
              'border-[#d9f972] bg-[#d9f972]' => $isResubmitted,
              'border-slate-200 bg-white' => !$isResubmitted,
            ])>
              <span>{{ $isResubmitted ? '› Verifikasi & lanjut ke pratinjau' : '› Lanjut ke pratinjau' }}</span>
            </a>
          </div>
        </div>
      </section>

      <div class="mt-4">
        <a href="{{ $backUrl }}"
          class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-zinc-900 hover:bg-slate-50">
          Kembali ke antrean
        </a>
      </div>
    </div>

    {{-- Panel Samping Rincian Pengajuan --}}
    <aside class="rounded-xl border border-slate-200 bg-white p-5">
      <p class="text-[10px] font-bold tracking-wider text-zinc-500 uppercase">INFORMASI PENGAJUAN</p>
      <h2 class="mt-1 text-base font-bold text-zinc-900">Rincian pengajuan</h2>

      <dl class="mt-4 space-y-3.5 divide-y divide-slate-100 text-xs">
        <div class="pt-0">
          <dt class="text-zinc-500">Nomor pengajuan</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letterNumber }}</dd>
        </div>
        <div class="pt-3.5">
          <dt class="text-zinc-500">Pemohon</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $applicantName }} · {{ $applicantNim }}</dd>
        </div>
        <div class="pt-3.5">
          <dt class="text-zinc-500">Keperluan</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $purpose }}</dd>
        </div>
        <div class="pt-3.5">
          <dt class="text-zinc-500">Ditujukan kepada</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $recipient }}</dd>
        </div>
        <div class="pt-3.5">
          <dt class="text-zinc-500">Unit pemroses</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">BAAK</dd>
        </div>
        <div class="pt-3.5">
          <dt class="text-zinc-500">{{ $isResubmitted ? 'Perbaikan dikirim ulang' : 'Diajukan' }}</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">
            {{ $isResubmitted ? '23 Desember 2026, 11.05 WIB' : '23 Desember 2026, 09.42 WIB' }}
          </dd>
        </div>
      </dl>
    </aside>
  </div>
@endsection