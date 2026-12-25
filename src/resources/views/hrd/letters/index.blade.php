@extends('layouts.sidedes', ['title' => 'Permohonan pegawai · SIDedes', 'breadcrumb' => 'Permohonan pegawai'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $role = 'HRD';

    $activeStatus = request()->query('status', 'Menunggu');
    $sort = request()->query('sort', 'latest');

    $letters = collect($letters ?? []);
    $categories = $categories ?? [];

    $countMenunggu = $stats['pending'] ?? $letters->whereIn('status', ['Menunggu', 'Menunggu Verifikasi'])->count();
    $countRevisi   = $stats['revision'] ?? $letters->where('status', 'Perlu revisi')->count();
    $countIssued   = $stats['issued'] ?? $letters->where('status', 'Terbit')->count();

    $badgeClass = [
      'Menunggu'            => 'bg-[#fef3c7] text-[#92400e]',
      'Menunggu Verifikasi' => 'bg-[#fef3c7] text-[#92400e]',
      'Perlu revisi'        => 'bg-[#e0e7ff] text-[#3730a3]',
      'Diverifikasi'        => 'bg-[#f3e8ff] text-[#6b21a8]',
      'Diproses'            => 'bg-[#f3e8ff] text-[#6b21a8]',
      'Terbit'              => 'bg-[#dcfce7] text-[#166534]',
    ];

    $statusLabels = [
      'Menunggu Verifikasi' => 'Menunggu',
      'Diproses'            => 'Diverifikasi',
    ];

    $statusDesc = [
      'Menunggu'     => 'permohonan menunggu',
      'Perlu revisi' => 'permohonan perlu revisi',
      'Diverifikasi' => 'permohonan diverifikasi',
    ];

    $filteredLetters = $letters->filter(function ($item) use ($activeStatus) {
      $st = $item->status ?? 'Menunggu';
      return match ($activeStatus) {
        'Menunggu'     => in_array($st, ['Menunggu', 'Menunggu Verifikasi'], true),
        'Perlu revisi' => $st === 'Perlu revisi',
        'Diverifikasi' => in_array($st, ['Diverifikasi', 'Diproses'], true),
        default        => true,
      };
    });

    if ($sort === 'oldest') {
      $filteredLetters = $filteredLetters->sortBy('created_at');
    }

    $rows = $filteredLetters->map(function ($item) use ($categories, $badgeClass, $statusLabels, $isPreview) {
      $st = $item->status ?? 'Menunggu';
      return [
        'number'         => $item->number ?? 'HRD-2026-024',
        'title'          => $categories[$item->category]['name'] ?? ($item->title ?? 'Surat Keterangan Kerja'),
        'applicant'      => $item->subject ?? ($item->applicant_name ?? 'Pegawai'),
        'is_resubmitted' => (bool) ($item->is_resubmitted ?? false),
        'date'           => isset($item->created_at) ? $item->created_at->translatedFormat('d M') : '23 Des',
        'badge_class'    => $badgeClass[$st] ?? 'bg-slate-100 text-slate-700',
        'status_label'   => $statusLabels[$st] ?? $st,
        'review_url'     => $isPreview
          ? url('/preview/letters/' . $item->id . '/hrd-review?role=HRD')
          : route('hrd.letters.review', $item->id),
      ];
    })->values();

    $tabUrl = function (array $params) use ($isPreview, $role) {
      $base = $isPreview ? url('/preview/letters') : route('letters.index');
      $query = array_merge($isPreview ? ['role' => $role] : [], $params);
      return $base . '?' . http_build_query($query);
    };
  @endphp

  <!-- Page Header -->
  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / HRD / SURAT KEPEGAWAIAN</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Permohonan pegawai</h1>
    <p class="mt-1 text-sm text-[#71717a]">Tinjau permohonan dosen dan tenaga kependidikan sebelum menerbitkan surat.</p>
  </div>

  <!-- 3 Kartu Ringkasan -->
  <section class="mt-5 grid grid-cols-1 gap-3.5 sm:grid-cols-3">
    <div class="flex items-start justify-between rounded-xl border border-[#e5e7eb] bg-white p-4">
      <div>
        <div class="text-xs font-medium text-[#71717a]">Menunggu tinjauan</div>
        <div class="mt-2.5 text-[28px] leading-none font-bold tracking-tight text-[#18181b]">{{ $countMenunggu }}</div>
      </div>
      <span class="grid size-8 place-items-center rounded-lg bg-[#fef3c7] text-[#b45309]">
        @include('partials.icon', ['name' => 'clock', 'size' => 16])
      </span>
    </div>

    <div class="flex items-start justify-between rounded-xl border border-[#e5e7eb] bg-white p-4">
      <div>
        <div class="text-xs font-medium text-[#71717a]">Perlu revisi</div>
        <div class="mt-2.5 text-[28px] leading-none font-bold tracking-tight text-[#18181b]">{{ $countRevisi }}</div>
      </div>
      <span class="grid size-8 place-items-center rounded-lg bg-[#e0e7ff] text-[#4338ca]">
        @include('partials.icon', ['name' => 'file', 'size' => 16])
      </span>
    </div>

    <div class="flex items-start justify-between rounded-xl border border-[#e5e7eb] bg-white p-4">
      <div>
        <div class="text-xs font-medium text-[#71717a]">Surat terbit</div>
        <div class="mt-2.5 text-[28px] leading-none font-bold tracking-tight text-[#18181b]">{{ $countIssued }}</div>
      </div>
      <span class="grid size-8 place-items-center rounded-lg bg-[#dcfce7] text-[#15803d]">
        @include('partials.icon', ['name' => 'check', 'size' => 16])
      </span>
    </div>
  </section>

  <!-- Tabel Daftar Permohonan Pegawai -->
  <section class="mt-5 overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
    <div class="px-5 pt-5 pb-4">
      <h2 class="text-base font-bold text-[#18181b]">Daftar permohonan pegawai</h2>
      <p class="mt-0.5 text-xs text-[#71717a]">Pilih permohonan untuk melihat data pegawai dan memeriksa kelengkapannya.</p>

      <!-- Filter Tabs & Urutan -->
      <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
          @foreach([
            ['Menunggu', "Menunggu ({$countMenunggu})"],
            ['Perlu revisi', "Perlu revisi ({$countRevisi})"],
            ['Diverifikasi', 'Diverifikasi'],
          ] as [$tabKey, $tabLabel])
            <a href="{{ $tabUrl(['status' => $tabKey, 'sort' => $sort]) }}"
              class="inline-flex min-h-8 items-center rounded-lg px-3 text-xs font-semibold transition {{ $activeStatus === $tabKey ? 'bg-[#f3e8ff] text-[#6b21a8]' : 'border border-[#e5e7eb] bg-white text-[#52525b] hover:bg-slate-50' }}">
              {{ $tabLabel }}
            </a>
          @endforeach
        </div>

        <a href="{{ $tabUrl(['status' => $activeStatus, 'sort' => $sort === 'latest' ? 'oldest' : 'latest']) }}"
          class="inline-flex min-h-8 items-center gap-1.5 rounded-lg border border-[#e5e7eb] bg-white px-3 text-xs font-medium text-[#52525b] hover:bg-slate-50">
          @include('partials.icon', ['name' => 'file', 'size' => 14])
          <span>{{ $sort === 'latest' ? 'Terbaru lebih dulu' : 'Terlama lebih dulu' }}</span>
        </a>
      </div>
    </div>

    <div class="overflow-x-auto border-t border-[#f1f5f9]">
      <table class="w-full text-left text-sm">
        <thead class="bg-[#f8fafc] text-[11px] font-semibold tracking-wider text-[#71717a] uppercase">
          <tr>
            <th class="px-5 py-3">No. permohonan</th>
            <th class="px-5 py-3">Jenis surat</th>
            <th class="px-5 py-3">Pemohon</th>
            <th class="px-5 py-3">Tanggal masuk</th>
            <th class="px-5 py-3">Status</th>
            <th class="px-5 py-3 text-right">Tindakan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#f1f5f9]">
          @if($rows->isEmpty())
            <tr>
              <td colspan="6" class="px-5 py-8 text-center text-sm text-[#71717a]">
                Tidak ada permohonan pada kategori ini.
              </td>
            </tr>
          @else
            @foreach($rows as $row)
              <tr class="hover:bg-slate-50/70">
                <td class="px-5 py-3.5 text-xs font-medium text-[#52525b]">{{ $row['number'] }}</td>
                <td class="px-5 py-3.5 font-semibold text-[#18181b]">{{ $row['title'] }}</td>
                <td class="px-5 py-3.5 text-[#52525b]">
                  <div class="flex flex-wrap items-center gap-2">
                    <span>{{ $row['applicant'] }}</span>
                    @if($row['is_resubmitted'])
                      <span class="inline-flex rounded-md bg-[#e0e7ff] px-2 py-0.5 text-[11px] font-semibold text-[#4338ca]">
                        Dikirim ulang
                      </span>
                    @endif
                  </div>
                </td>
                <td class="px-5 py-3.5 text-xs text-[#71717a]">{{ $row['date'] }}</td>
                <td class="px-5 py-3.5">
                  <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $row['badge_class'] }}">
                    {{ $row['status_label'] }}
                  </span>
                </td>
                <td class="px-5 py-3.5 text-right">
                  <a href="{{ $row['review_url'] }}"
                    class="inline-flex items-center gap-1 text-xs font-semibold text-[#6b21a8] hover:underline">
                    Tinjau <span>&rsaquo;</span>
                  </a>
                </td>
              </tr>
            @endforeach
          @endif
        </tbody>
      </table>
    </div>

    <div class="border-t border-[#f1f5f9] px-5 py-3 text-xs text-[#71717a]">
      Menampilkan {{ $rows->count() }} dari {{ $rows->count() }} {{ $statusDesc[$activeStatus] ?? 'permohonan' }}
    </div>
  </section>
@endsection
