@extends('layouts.sidedes', ['title' => 'Konfirmasi Penerbitan · SIDedes', 'breadcrumb' => 'Antrean verifikasi'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $id = $letter->id ?? '01941234-5678-7000-8000-000000000001';
    $backUrl = $isPreview ? url("/preview/letters/{$id}/template-preview?role=BAAK") : route('baak.letters.template-preview', $id);
    $publishUrl = $isPreview ? url("/preview/letters/{$id}/published?role=BAAK") : route('baak.letters.publish', $id);
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-wider uppercase" style="color: #6b21a8;">SIDEDES / BAAK / PENERBITAN SURAT
    </p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-zinc-900">Konfirmasi penerbitan</h1>
    <p class="mt-1 text-sm text-zinc-500">Periksa sekali lagi sebelum surat tersedia untuk diunduh oleh mahasiswa.</p>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <form method="{{ $isPreview ? 'GET' : 'POST' }}" action="{{ $publishUrl }}"
      class="overflow-hidden rounded-xl border border-slate-200 bg-white">
      @if(!$isPreview) @csrf @endif

      <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 text-white"
        style="background: linear-gradient(90deg, #2c1a47 0%, #412866 100%);">
        <div class="flex items-center gap-3.5">
          <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white/15">
            @include('partials.icon', ['name' => 'file', 'size' => 19])
          </span>
          <div>
            <h2 class="text-lg font-bold">{{ $letter->title ?? 'Surat Aktif Kuliah' }}</h2>
            <p class="text-xs text-purple-200">{{ $letter->number ?? 'AKD-2026-048' }} ·
              {{ $letter->applicant_name ?? 'Nadia Putri' }}</p>
          </div>
        </div>
        <span class="rounded-full px-3 py-1 text-xs font-semibold"
          style="background-color: #f3e8ff; color: #6b21a8;">Diverifikasi</span>
      </div>

      <div class="p-6">
        <h3 class="text-base font-bold text-zinc-900">Terbitkan {{ $letter->title ?? 'Surat Aktif Kuliah' }}?</h3>
        <p class="mt-0.5 text-xs text-zinc-500">Surat akan diterbitkan untuk
          {{ $letter->applicant_name ?? 'Nadia Putri' }} dari pengajuan {{ $letter->number ?? 'AKD-2026-048' }}.</p>

        <div class="mt-4 space-y-3">
          <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs">
            <span class="grid size-8 place-items-center rounded-lg" style="background-color: #dcfce7; color: #15803d;">
              @include('partials.icon', ['name' => 'check', 'size' => 15])
            </span>
            <div>
              <div class="font-bold text-zinc-900">Data mahasiswa telah diverifikasi</div>
              <div class="text-zinc-500">{{ $letter->applicant_name ?? 'Nadia Putri' }} · 23104027 · S1 Keperawatan</div>
            </div>
          </div>

          <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs">
            <span class="grid size-8 place-items-center rounded-lg" style="background-color: #dcfce7; color: #15803d;">
              @include('partials.icon', ['name' => 'file', 'size' => 15])
            </span>
            <div>
              <div class="font-bold text-zinc-900">Draf dari templat sudah siap</div>
              <div class="text-zinc-500">Surat Aktif Kuliah.pdf · 1 halaman</div>
            </div>
          </div>
        </div>

        <div class="mt-4 rounded-xl border p-3.5 text-xs"
          style="border-color: #bbf7d0; background-color: #f0fdf4; color: #166534;">
          <div class="font-bold">Setelah diterbitkan</div>
          <p class="mt-0.5">Status menjadi Terbit dan mahasiswa dapat mengunduh PDF dari Pengajuan saya.</p>
        </div>

        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5">
          <a href="{{ $backUrl }}"
            class="inline-flex min-h-10 items-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-zinc-900 hover:bg-slate-50">
            Kembali ke pratinjau
          </a>
          <button type="submit" style="background-color: #d9f972;"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg px-4 text-xs font-semibold text-zinc-900">
            Ya, terbitkan surat
          </button>
        </div>
      </div>
    </form>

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
          <dt class="text-zinc-500">Unit pemroses</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">BAAK</dd>
        </div>
      </dl>
    </aside>
  </div>
@endsection