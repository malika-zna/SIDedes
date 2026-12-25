@extends('layouts.sidedes', ['title' => 'Antrean Verifikasi · SIDedes', 'breadcrumb' => 'Antrean verifikasi'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $activeTab = request('status', 'Menunggu');
    $subFilter = request('sub'); // 'resubmitted' untuk filter "Dikirim ulang"

    $tabUrl = fn(array $params) => $isPreview
      ? url('/preview/letters?' . http_build_query(array_merge(['role' => 'BAAK'], $params)))
      : route('letters.index', $params);

    $verifyUrl = fn($id) => $isPreview
      ? url("/preview/letters/{$id}/verify?role=BAAK")
      : route('baak.letters.verify', $id);

    $filteredLetters = collect($letters)->filter(function ($item) use ($activeTab, $subFilter) {
      $st = $item->status ?? 'Menunggu';
      if ($activeTab === 'Menunggu' && !in_array($st, ['Menunggu', 'Menunggu Verifikasi']))
        return false;
      if ($activeTab === 'Perlu revisi' && $st !== 'Perlu revisi')
        return false;
      if ($activeTab === 'Diverifikasi' && !in_array($st, ['Diverifikasi', 'Terbit']))
        return false;
      if ($subFilter === 'resubmitted' && empty($item->is_resubmitted))
        return false;
      return true;
    });
  @endphp

  <!-- Header -->
  <div>
    <p class="text-[11px] font-bold tracking-wider uppercase" style="color: #6b21a8;">SIDEDES / BAAK / SURAT AKADEMIK</p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-zinc-900">Antrean verifikasi</h1>
    <p class="mt-1 text-sm text-zinc-500">Tinjau pengajuan mahasiswa sebelum meminta revisi atau menerbitkan surat.</p>
  </div>

  <!-- 3 Kartu Ringkasan -->
  <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="flex items-start justify-between rounded-xl border border-slate-200 bg-white p-5">
      <div>
        <div class="text-xs font-medium text-zinc-500">Menunggu verifikasi</div>
        <div class="mt-2.5 text-3xl font-bold text-zinc-900">{{ $stats['pending'] ?? 12 }}</div>
      </div>
      <span class="grid size-8 place-items-center rounded-lg" style="background-color: #fef3c7; color: #b45309;">
        @include('partials.icon', ['name' => 'clock', 'size' => 16])
      </span>
    </div>

    <div class="flex items-start justify-between rounded-xl border border-slate-200 bg-white p-5">
      <div>
        <div class="text-xs font-medium text-zinc-500">Perlu revisi</div>
        <div class="mt-2.5 text-3xl font-bold text-zinc-900">{{ $stats['revision'] ?? 5 }}</div>
      </div>
      <span class="grid size-8 place-items-center rounded-lg" style="background-color: #e0e7ff; color: #4338ca;">
        @include('partials.icon', ['name' => 'edit', 'size' => 16])
      </span>
    </div>

    <div class="flex items-start justify-between rounded-xl border border-slate-200 bg-white p-5">
      <div>
        <div class="text-xs font-medium text-zinc-500">Surat terbit</div>
        <div class="mt-2.5 text-3xl font-bold text-zinc-900">{{ $stats['issued'] ?? 31 }}</div>
      </div>
      <span class="grid size-8 place-items-center rounded-lg" style="background-color: #dcfce7; color: #15803d;">
        @include('partials.icon', ['name' => 'check', 'size' => 16])
      </span>
    </div>
  </div>

  <!-- Tabel Pengajuan Akademik -->
  <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white">
    <div class="p-5 pb-4">
      <h2 class="text-base font-bold text-zinc-900">Pengajuan akademik</h2>
      <p class="mt-0.5 text-xs text-zinc-500">
        {{ $subFilter === 'resubmitted' ? 'Tinjau pengajuan yang dikirim ulang setelah mahasiswa melakukan perbaikan.' : 'Pilih pengajuan untuk melihat data mahasiswa dan meninjau berkas.' }}
      </p>

      <!-- Tabs & Sort -->
      <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
          @foreach([
              ['Menunggu', 'Menunggu (' . ($stats['pending'] ?? 12) . ')'],
              ['Perlu revisi', 'Perlu revisi (' . ($stats['revision'] ?? 5) . ')'],
              ['Diverifikasi', 'Diverifikasi'],
            ] as [$tabVal, $tabLabel])
            @php $isActive = $activeTab === $tabVal; @endphp
            <a href="{{ $tabUrl(['status' => $tabVal]) }}"
              style="{{ $isActive ? 'background-color: #f3e8ff; color: #6b21a8; border-color: #d8b4fe;' : 'background-color: #ffffff; color: #52525b; border-color: #e5e7eb;' }}"
              class="rounded-lg border px-3 py-1.5 text-xs font-semibold transition">
              {{ $tabLabel }}
            </a>
          @endforeach
        </div>

        <a href="{{ $tabUrl(['status' => $activeTab, 'sub' => $subFilter === 'resubmitted' ? null : 'resubmitted']) }}"
          class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-600 hover:bg-slate-50">
          @include('partials.icon', ['name' => 'clock', 'size' => 14])
          <span>{{ $subFilter === 'resubmitted' ? 'Semua pengajuan' : 'Filter: Dikirim ulang' }}</span>
        </a>
      </div>

      <!-- Bar Filter Aktif (Gambar 9) -->
      @if($subFilter === 'resubmitted')
        <div class="mt-3 flex items-center gap-2 border-t border-slate-100 pt-3 text-xs">
          <span class="text-zinc-500">Filter dalam {{ $activeTab }}:</span>
          <span class="rounded px-2 py-0.5 font-semibold" style="background-color: #e0e7ff; color: #3730a3;">Dikirim
            ulang</span>
          <a href="{{ $tabUrl(['status' => $activeTab]) }}" class="font-semibold underline" style="color: #6b21a8;">Hapus
            filter</a>
        </div>
      @endif
    </div>

    <div class="overflow-x-auto border-t border-slate-100">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-[11px] font-semibold tracking-wider text-zinc-500 uppercase">
          <tr>
            <th class="px-5 py-3">No. pengajuan</th>
            <th class="px-5 py-3">Jenis surat</th>
            <th class="px-5 py-3">Pemohon</th>
            <th class="px-5 py-3">Tanggal masuk</th>
            <th class="px-5 py-3">Status</th>
            <th class="px-5 py-3 text-right">Tindakan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($filteredLetters as $item)
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5 font-semibold text-zinc-900">{{ $item->number ?? 'AKD-2026-048' }}</td>
              <td class="px-5 py-3.5 text-zinc-800">
                {{ $categories[$item->category]['name'] ?? $item->title ?? 'Surat Aktif Kuliah' }}</td>
              <td class="px-5 py-3.5">
                <div class="flex flex-wrap items-center gap-1.5">
                  <span class="font-medium text-zinc-800">{{ $item->applicant_name ?? 'Nadia Putri' }}</span>
                  @if(!empty($item->is_resubmitted) || $subFilter === 'resubmitted')
                    <span class="rounded px-2 py-0.5 text-[10px] font-semibold"
                      style="background-color: #e0e7ff; color: #3730a3;">Dikirim ulang</span>
                  @endif
                </div>
                @if(!empty($item->is_resubmitted) || $subFilter === 'resubmitted')
                  <div class="mt-0.5 text-[11px] text-zinc-400">23 Des 2026, 11.05 WIB</div>
                @endif
              </td>
              <td class="px-5 py-3.5 text-xs text-zinc-500">{{ $item->created_at?->translatedFormat('d M') ?? '23 Des' }}
              </td>
              <td class="px-5 py-3.5">
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold"
                  style="background-color: #fef3c7; color: #92400e;">
                  {{ $item->status ?? 'Menunggu' }}
                </span>
              </td>
              <td class="px-5 py-3.5 text-right">
                <a href="{{ $verifyUrl($item->id) }}" class="text-xs font-semibold hover:underline" style="color: #6b21a8;">
                  Tinjau ›
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-5 py-8 text-center text-xs text-zinc-500">Tidak ada pengajuan pada kategori ini.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="flex items-center justify-between border-t border-slate-100 px-5 py-3 text-xs text-zinc-500">
      <span>Menampilkan {{ $filteredLetters->count() }} pengajuan {{ strtolower($activeTab) }}</span>
      <span class="rounded-lg border border-slate-200 px-3 py-1 font-medium text-zinc-600">› Berikutnya</span>
    </div>
  </section>
@endsection