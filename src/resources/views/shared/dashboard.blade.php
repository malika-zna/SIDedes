@extends('layouts.sidedes', ['title' => 'Dasbor · SIDedes', 'breadcrumb' => 'Dasbor'])

@section('content')
  @php
    $user = auth()->user() ?? ($previewUser ?? null);
    $role = $user?->role ?? 'MAHASISWA';
    $firstName = explode(' ', $user?->name ?? 'Tamu')[0];

    $roleConfig = [
      'MAHASISWA' => [
        'eyebrow' => 'SIDEDES / MAHASISWA',
        'heading' => "Halo, {$firstName}!",
        'subheading' => 'Ajukan surat akademik dan pantau statusnya di satu tempat.',
        'bannerTag' => 'LAYANAN SURAT AKADEMIK',
        'bannerTitle' => 'Butuh surat dari kampus?',
        'bannerDesc' => 'Pilih jenis surat, lengkapi pengajuan, lalu pantau prosesnya di sini.',
        'bannerBtn' => 'Ajukan surat',
        'bannerAction' => 'create',
        'periodLabel' => 'Semua waktu',
        'tableTitle' => 'Pengajuan saya',
        'tableSub' => 'Status terbaru permohonan surat akademik Anda.',
        'secondCol' => 'No. pengajuan',
        'cards' => [
          ['Total pengajuan', $stats['total'] ?? 6, 'history', 'bg-[#f3e8ff] text-[#6b21a8]'],
          ['Dalam proses', $stats['processing'] ?? 2, 'clock', 'bg-[#fef3c7] text-[#b45309]'],
          ['Siap diunduh', $stats['issued'] ?? 3, 'check', 'bg-[#dcfce7] text-[#15803d]'],
          ['Perlu revisi', $stats['pending'] ?? 1, 'file', 'bg-[#e0e7ff] text-[#4338ca]'],
        ],
      ],
      'BAAK' => [
        'eyebrow' => 'SIDEDES / BAAK',
        'heading' => 'Dasbor BAAK',
        'subheading' => 'Kelola pengajuan, verifikasi, dan penerbitan surat akademik.',
        'bannerTag' => 'PRIORITAS HARI INI',
        'bannerTitle' => ($stats['pending'] ?? 12) . ' pengajuan perlu diverifikasi',
        'bannerDesc' => 'Periksa berkas mahasiswa sebelum menerbitkan surat akademik.',
        'bannerBtn' => 'Buka antrean',
        'bannerAction' => 'link',
        'periodLabel' => 'Bulan ini',
        'tableTitle' => 'Pengajuan akademik terbaru',
        'tableSub' => 'Permohonan surat masuk dari mahasiswa.',
        'secondCol' => 'Pemohon',
        'cards' => [
          ['Pengajuan masuk', $stats['total'] ?? 48, 'history', 'bg-[#f3e8ff] text-[#6b21a8]'],
          ['Menunggu verifikasi', $stats['pending'] ?? 12, 'clock', 'bg-[#fef3c7] text-[#b45309]'],
          ['Surat terbit', $stats['issued'] ?? 31, 'check', 'bg-[#dcfce7] text-[#15803d]'],
          ['Perlu revisi', $stats['processing'] ?? 5, 'file', 'bg-[#e0e7ff] text-[#4338ca]'],
        ],
      ],
      'HRD' => [
        'eyebrow' => 'SIDEDES / HRD',
        'heading' => 'Dasbor HRD',
        'subheading' => 'Kelola permohonan, penerbitan, dan arsip surat kepegawaian.',
        'bannerTag' => 'PRIORITAS HARI INI',
        'bannerTitle' => ($stats['pending'] ?? 6) . ' permohonan perlu ditinjau',
        'bannerDesc' => 'Tinjau dokumen pegawai dan siapkan surat berdasarkan templat.',
        'bannerBtn' => 'Tinjau permohonan',
        'bannerAction' => 'link',
        'periodLabel' => 'Bulan ini',
        'tableTitle' => 'Permohonan pegawai terbaru',
        'tableSub' => 'Permohonan dari dosen dan tenaga kependidikan.',
        'secondCol' => 'Pemohon',
        'cards' => [
          ['Permohonan masuk', $stats['total'] ?? 24, 'history', 'bg-[#f3e8ff] text-[#6b21a8]'],
          ['Menunggu tinjauan', $stats['pending'] ?? 6, 'clock', 'bg-[#fef3c7] text-[#b45309]'],
          ['Surat terbit', $stats['issued'] ?? 15, 'check', 'bg-[#dcfce7] text-[#15803d]'],
          ['Perlu revisi', $stats['processing'] ?? 3, 'file', 'bg-[#e0e7ff] text-[#4338ca]'],
        ],
      ],
      'ADMIN' => [
        'eyebrow' => 'SIDEDES / ADMIN',
        'heading' => 'Dasbor Admin',
        'subheading' => 'Pantau akun, hak akses, dan aktivitas persuratan kampus.',
        'bannerTag' => 'ADMINISTRASI SISTEM',
        'bannerTitle' => 'Kelola akses ke layanan surat',
        'bannerDesc' => 'Kelola akun dan atur izin untuk BAAK, HRD, mahasiswa, dan admin.',
        'bannerBtn' => 'Kelola pengguna',
        'bannerAction' => 'admin',
        'periodLabel' => 'Saat ini',
        'tableTitle' => 'Aktivitas sistem terbaru',
        'tableSub' => 'Perubahan akun, akses, dan konfigurasi persuratan.',
        'secondCol' => 'Oleh',
        'cards' => [
          ['Pengguna aktif', '1.248', 'users', 'bg-[#f3e8ff] text-[#6b21a8]'],
          ['Peran tersedia', '4', 'shield', 'bg-[#e0f2fe] text-[#0369a1]'],
          ['Templat aktif', '18', 'file', 'bg-[#dcfce7] text-[#15803d]'],
          ['Undangan tertunda', '7', 'clock', 'bg-[#fef3c7] text-[#b45309]'],
        ],
      ],
    ];

    $cfg = $roleConfig[$role] ?? $roleConfig['MAHASISWA'];

    $badgeClass = [
      'Menunggu' => 'bg-[#fef3c7] text-[#92400e]',
      'Menunggu Verifikasi' => 'bg-[#fef3c7] text-[#92400e]',
      'Diverifikasi' => 'bg-[#f3e8ff] text-[#6b21a8]',
      'Diproses' => 'bg-[#f3e8ff] text-[#6b21a8]',
      'Perlu revisi' => 'bg-[#e0e7ff] text-[#3730a3]',
      'Terbit' => 'bg-[#dcfce7] text-[#166534]',
      'Selesai' => 'bg-[#dcfce7] text-[#166534]',
    ];
  @endphp

  <!-- Page Header & Tanggal -->
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">{{ $cfg['eyebrow'] }}</p>
      <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">{{ $cfg['heading'] }}</h1>
      <p class="mt-1 text-sm text-[#71717a]">{{ $cfg['subheading'] }}</p>
    </div>
    <div
      class="inline-flex items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-3.5 py-2 text-xs font-medium text-[#52525b]">
      @include('partials.icon', ['name' => 'clock', 'size' => 15])
      <span>{{ now()->translatedFormat('d F Y') }}</span>
    </div>
  </div>

  <!-- Hero Banner Ungu -->
  <section
    class="relative mt-5 overflow-hidden rounded-2xl bg-gradient-to-r from-[#2c1a47] via-[#341f54] to-[#412866] px-6 py-6 text-white sm:px-8">
    <div class="relative z-10 max-w-xl">
      <p class="text-[11px] font-bold tracking-[.14em] text-[#d8b4fe] uppercase">{{ $cfg['bannerTag'] }}</p>
      <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-white sm:text-[26px]">{{ $cfg['bannerTitle'] }}</h2>
      <p class="mt-1 text-sm text-[#d4cde0]">{{ $cfg['bannerDesc'] }}</p>

      @if($cfg['bannerAction'] === 'create')
        @php
          $createUrl = isset($previewUser) ? url('/preview/letters/create?role=MAHASISWA') : route('letters.create');
        @endphp
        <a href="{{ $createUrl }}"
          class="mt-4 inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-[13px] font-semibold text-[#18181b] hover:bg-[#e3fc92]">
          @include('partials.icon', ['name' => 'plus', 'size' => 16]) {{ $cfg['bannerBtn'] }}
        </a>
      @elseif($cfg['bannerAction'] === 'admin')
        <a href="{{ route('activity.index') }}"
          class="mt-4 inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-[13px] font-semibold text-[#18181b] hover:bg-[#e3fc92]">
          @include('partials.icon', ['name' => 'users', 'size' => 16]) {{ $cfg['bannerBtn'] }}
        </a>
      @else
        <a href="{{ route('letters.index') }}"
          class="mt-4 inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-[13px] font-semibold text-[#18181b] hover:bg-[#e3fc92]">
          @include('partials.icon', ['name' => 'history', 'size' => 16]) {{ $cfg['bannerBtn'] }}
        </a>
      @endif
    </div>

    <!-- Ilustrasi Dokumen di Kanan Banner -->
    <div class="pointer-events-none absolute right-10 top-1/2 hidden -translate-y-1/2 md:block">
      <div class="relative flex items-center justify-center">
        <div class="h-24 w-20 -rotate-6 rounded-xl bg-white/15 backdrop-blur-xs"></div>
        <div class="-ml-14 h-24 w-20 rotate-3 rounded-xl bg-white p-3 shadow-lg">
          <div class="h-2 w-10 rounded bg-[#7e22ce]"></div>
          <div class="mt-2 h-1.5 w-14 rounded bg-slate-200"></div>
          <div class="mt-1.5 h-1.5 w-12 rounded bg-slate-200"></div>
          <div class="mt-1.5 h-1.5 w-9 rounded bg-slate-200"></div>
        </div>
        <div
          class="absolute -bottom-2 -right-3 grid size-9 place-items-center rounded-full bg-[#d9f972] text-[#18181b] shadow">
          @include('partials.icon', ['name' => 'check', 'size' => 18])
        </div>
      </div>
    </div>
  </section>

  <!-- Ringkasan 4 Kartu -->
  <section class="mt-6">
    <div class="mb-3 flex items-center justify-between">
      <h2 class="text-base font-bold text-[#18181b]">Ringkasan</h2>
      <span class="flex items-center gap-1.5 text-xs text-[#71717a]">
        @include('partials.icon', ['name' => 'clock', 'size' => 14]) {{ $cfg['periodLabel'] }}
      </span>
    </div>

    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
      @foreach($cfg['cards'] as [$label, $count, $icon, $tone])
        <div class="flex items-start justify-between rounded-xl border border-[#e5e7eb] bg-white p-4">
          <div>
            <div class="text-xs font-medium text-[#71717a]">{{ $label }}</div>
            <div class="mt-2.5 text-[28px] leading-none font-bold tracking-tight text-[#18181b]">{{ $count }}</div>
          </div>
          <span class="grid size-8 place-items-center rounded-lg {{ $tone }}">
            @include('partials.icon', ['name' => $icon, 'size' => 16])
          </span>
        </div>
      @endforeach
    </div>
  </section>

  <!-- Konten Utama: Tabel Kiri + Panel Samping Kanan -->
  <div class="mt-6 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <!-- Tabel Kiri -->
    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
      <div class="flex items-center justify-between gap-2 border-b border-[#f1f5f9] px-5 py-4">
        <div>
          <h2 class="text-base font-bold text-[#18181b]">{{ $cfg['tableTitle'] }}</h2>
          <p class="mt-0.5 text-xs text-[#71717a]">{{ $cfg['tableSub'] }}</p>
        </div>
        @php
          $createUrl = isset($previewUser) ? url('/preview/letters/create?role=MAHASISWA') : route('letters.create');
        @endphp
        <a href="{{ $createUrl }}" class="text-xs font-semibold text-[#6b21a8] hover:underline">
          Lihat semua →
        </a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-[#f8fafc] text-[11px] font-semibold tracking-wider text-[#71717a] uppercase">
            <tr>
              <th class="px-5 py-3">{{ $role === 'ADMIN' ? 'Aktivitas' : 'Jenis surat' }}</th>
              <th class="px-5 py-3">{{ $cfg['secondCol'] }}</th>
              <th class="px-5 py-3">Status</th>
              <th class="px-5 py-3 text-right">Tanggal</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#f1f5f9]">
            @forelse($recentLetters as $letter)
              @php
                $status = $letter->status ?? 'Menunggu';
                $badge = $badgeClass[$status] ?? 'bg-slate-100 text-slate-700';
              @endphp
              <tr class="hover:bg-slate-50/70">
                <td class="px-5 py-3.5 font-medium text-[#18181b]">
                  {{ $categories[$letter->category]['name'] ?? $letter->title ?? 'Surat Akademik' }}
                </td>
                <td class="px-5 py-3.5 text-[#52525b]">
                  {{ $role === 'MAHASISWA' ? ($letter->number ?? 'AKD-2026-048') : ($letter->applicant_name ?? 'Nadia Putri') }}
                </td>
                <td class="px-5 py-3.5">
                  <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badge }}">
                    {{ $status }}
                  </span>
                </td>
                <td class="px-5 py-3.5 text-right text-xs text-[#71717a]">
                  {{ $letter->created_at ? $letter->created_at->translatedFormat('d M') : '23 Des' }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-5 py-8 text-center text-sm text-[#71717a]">
                  Belum ada data untuk ditampilkan.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="flex items-center justify-between border-t border-[#f1f5f9] px-5 py-3 text-xs text-[#71717a]">
        <span>Menampilkan {{ $recentLetters->count() }} entri terbaru</span>
        <a href="{{ route('letters.index') }}" class="font-medium text-[#52525b] hover:text-[#18181b]">
          Ekspor ke Spreadsheet
        </a>
      </div>
    </section>

    <!-- Panel Samping Kanan -->
    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      @if($role === 'MAHASISWA')
        <h2 class="text-base font-bold text-[#18181b]">Cara pengajuan</h2>
        <p class="mt-0.5 text-xs text-[#71717a]">Tiga langkah mendapatkan surat</p>

        <ol class="mt-4 space-y-3.5">
          @foreach([
              ['file', 'Pilih jenis surat', 'Pilih surat sesuai kebutuhan Anda.', 'bg-[#f3e8ff] text-[#6b21a8]'],
              ['edit', 'Lengkapi persyaratan', 'Isi formulir dan unggah berkas bila diminta.', 'bg-[#e0e7ff] text-[#4338ca]'],
              ['check', 'Unduh surat terbit', 'Cek status, lalu unduh surat yang sudah terbit.', 'bg-[#dcfce7] text-[#15803d]'],
            ] as [$ic, $stepTitle, $stepDesc, $icTone])
            <li class="flex items-start gap-3">
              <span class="grid size-7 shrink-0 place-items-center rounded-lg {{ $icTone }}">
                @include('partials.icon', ['name' => $ic, 'size' => 14])
              </span>
              <div>
                <div class="text-xs font-semibold text-[#18181b]">{{ $stepTitle }}</div>
                <p class="mt-0.5 text-xs text-[#71717a]">{{ $stepDesc }}</p>
              </div>
            </li>
          @endforeach
        </ol>

        <p class="mt-4 border-t border-[#f1f5f9] pt-3 text-xs text-[#71717a]">
          Pantau hasil verifikasi di Pengajuan saya.
        </p>
      @elseif($role === 'BAAK' || $role === 'HRD')
        @php
          $topItems = $role === 'BAAK'
            ? [['Surat Aktif Kuliah', 22, 48], ['Surat Pengantar Ijin Penelitian', 14, 48], ['Surat Keterangan Alumni', 7, 48], ['Jenis lainnya', 5, 48]]
            : [['Surat Tugas', 10, 24], ['Surat Keterangan Kerja', 7, 24], ['Surat Izin Cuti', 5, 24], ['Jenis lainnya', 2, 24]];
        @endphp
        <h2 class="text-base font-bold text-[#18181b]">Jenis surat teratas</h2>
        <p class="mt-0.5 text-xs text-[#71717a]">
          {{ $role === 'BAAK' ? '48 pengajuan bulan ini' : '24 permohonan bulan ini' }}
        </p>

        <div class="mt-4 space-y-3">
          @foreach($topItems as [$itemName, $val, $max])
            @php $pct = max(6, round(($val / max(1, $max)) * 100)); @endphp
            <div>
              <div class="flex justify-between text-xs">
                <span class="font-medium text-[#18181b]">{{ $itemName }}</span>
                <span class="text-[#71717a]">{{ $val }}</span>
              </div>
              <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-[#6b21a8]" style="width: {{ $pct }}%"></div>
              </div>
            </div>
          @endforeach
        </div>

        <p class="mt-4 border-t border-[#f1f5f9] pt-3 text-xs text-[#71717a]">
          {{ $role === 'BAAK' ? 'Surat Aktif Kuliah paling sering diajukan.' : 'Surat Tugas paling sering diminta.' }}
        </p>
      @elseif($role === 'ADMIN')
        <h2 class="text-base font-bold text-[#18181b]">Pengguna per peran</h2>
        <p class="mt-0.5 text-xs text-[#71717a]">1.248 akun aktif</p>

        <div class="mt-4 space-y-3">
          @foreach([
              ['Mahasiswa', '1.200', 96],
              ['BAAK', '24', 12],
              ['HRD', '18', 10],
              ['Admin', '6', 5],
            ] as [$rName, $rCount, $pct])
            <div>
              <div class="flex justify-between text-xs">
                <span class="font-medium text-[#18181b]">{{ $rName }}</span>
                <span class="text-[#71717a]">{{ $rCount }}</span>
              </div>
              <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-[#6b21a8]" style="width: {{ $pct }}%"></div>
              </div>
            </div>
          @endforeach
        </div>

        <p class="mt-4 border-t border-[#f1f5f9] pt-3 text-xs text-[#71717a]">
          Setiap pengguna dihitung berdasarkan peran utama.
        </p>
      @endif
    </aside>
  </div>
@endsection