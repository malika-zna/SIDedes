@extends('layouts.sidedes', ['title' => 'Surat Berhasil Diterbitkan · SIDedes', 'breadcrumb' => 'Surat terbit'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $id = $letter->id ?? '01941234-5678-7000-8000-000000000001';
    $queueUrl = $isPreview ? url('/preview/letters?role=BAAK') : route('letters.index');
    $issuedUrl = $isPreview ? url('/preview/letters?role=BAAK&status=Diverifikasi') : route('letters.index', ['status' => 'Terbit']);
    $pdfUrl = $isPreview ? url("/preview/letters/{$id}/preview?role=BAAK") : route('letters.pdf', $id);
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-wider uppercase" style="color: #6b21a8;">SIDEDES / BAAK / SURAT TERBIT</p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-zinc-900">Surat berhasil diterbitkan</h1>
    <p class="mt-1 text-sm text-zinc-500">{{ $letter->title ?? 'Surat Aktif Kuliah' }} kini tersedia untuk mahasiswa di
      Pengajuan saya.</p>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">
      <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 text-white"
        style="background: linear-gradient(90deg, #2c1a47 0%, #412866 100%);">
        <div class="flex items-center gap-3.5">
          <span class="grid size-10 shrink-0 place-items-center rounded-xl text-zinc-900"
            style="background-color: #d9f972;">
            @include('partials.icon', ['name' => 'check', 'size' => 20])
          </span>
          <div>
            <h2 class="text-lg font-bold">{{ $letter->title ?? 'Surat Aktif Kuliah' }} telah terbit</h2>
            <p class="text-xs text-purple-200">{{ $letter->number ?? 'AKD-2026-048' }} ·
              {{ $letter->applicant_name ?? 'Nadia Putri' }}</p>
          </div>
        </div>
        <span class="rounded-full px-3 py-1 text-xs font-semibold"
          style="background-color: #dcfce7; color: #166534;">Terbit</span>
      </div>

      <div class="p-6">
        <h3 class="text-base font-bold text-zinc-900">Bukti penerbitan</h3>
        <p class="mt-0.5 text-xs text-zinc-500">Pengajuan ini telah selesai diproses oleh BAAK.</p>

        <div class="mt-4 grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
          <div>
            <div class="text-zinc-500">Nomor pengajuan</div>
            <div class="mt-0.5 text-sm font-semibold text-zinc-900">{{ $letter->number ?? 'AKD-2026-048' }}</div>
          </div>
          <div>
            <div class="text-zinc-500">Waktu terbit</div>
            <div class="mt-0.5 text-sm font-semibold text-zinc-900">23 Desember 2026, 11.30 WIB</div>
          </div>
          <div>
            <div class="text-zinc-500">Diterbitkan oleh</div>
            <div class="mt-0.5 text-sm font-semibold text-zinc-900">
              {{ ($previewUser ?? auth()->user())?->name ?? 'Sari Wulandari' }} · BAAK</div>
          </div>
          <div>
            <div class="text-zinc-500">Templat surat</div>
            <div class="mt-0.5 text-sm font-semibold text-zinc-900">{{ $letter->title ?? 'Surat Aktif Kuliah' }}</div>
          </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-4 rounded-xl border p-4"
          style="border-color: #bbf7d0; background-color: #f0fdf4;">
          <div>
            <div class="text-xs font-bold text-zinc-900">Surat Aktif Kuliah.pdf</div>
            <p class="mt-0.5 text-xs text-zinc-500">Dokumen contoh · 1 halaman</p>
          </div>
          <a href="{{ $pdfUrl }}"
            class="inline-flex min-h-10 items-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-zinc-900 hover:bg-slate-50">
            › Lihat surat
          </a>
        </div>

        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5">
          <a href="{{ $queueUrl }}"
            class="inline-flex min-h-10 items-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-zinc-900 hover:bg-slate-50">
            Kembali ke antrean
          </a>
          <a href="{{ $issuedUrl }}" style="background-color: #d9f972;"
            class="inline-flex min-h-10 items-center rounded-lg px-4 text-xs font-semibold text-zinc-900">
            › Buka surat terbit
          </a>
        </div>
      </div>
    </section>

    <aside class="rounded-xl border border-slate-200 bg-white p-5">
      <p class="text-[10px] font-bold tracking-wider text-zinc-500 uppercase">INFORMASI PENGAJUAN</p>
      <h3 class="mt-1.5 text-base font-bold text-zinc-900">Rincian pengajuan</h3>
      <dl class="mt-4 space-y-3 text-xs">
        <div>
          <dt class="text-zinc-500">Nomor pengajuan</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->number ?? 'AKD-2026-048' }}</dd>
        </div>
        <div>
          <dt class="text-zinc-500">Pemohon</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->applicant_name ?? 'Nadia Putri' }} · 23104027</dd>
        </div>
        <div>
          <dt class="text-zinc-500">Keperluan</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->purpose ?? 'Beasiswa' }}</dd>
        </div>
        <div>
          <dt class="text-zinc-500">Ditujukan kepada</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->recipient ?? 'Panitia Seleksi Beasiswa' }}</dd>
        </div>
        <div>
          <dt class="text-zinc-500">Tanggal terbit</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">23 Desember 2026</dd>
        </div>
      </dl>
    </aside>
  </div>
@endsection