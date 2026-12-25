@extends('layouts.sidedes', ['title' => 'Peran & akses · SIDedes', 'breadcrumb' => 'Peran & akses'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $manageUsersUrl = $isPreview ? url('/preview/admin/users?role=ADMIN') : url('/admin/users');
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / ADMIN / PERAN &amp; AKSES</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Peran &amp; akses</h1>
    <p class="mt-1 text-sm text-[#71717a]">Bandingkan izin tiap peran dan kelola penugasan peran pengguna.</p>
  </div>

  <!-- 4 Kartu Ringkasan Peran -->
  <section class="mt-5 grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['BAAK', '24', 'Kelola pengajuan dan penerbitan surat akademik.', 'file', 'bg-[#f3e8ff] text-[#6b21a8]'],
        ['HRD', '18', 'Kelola permohonan dan penerbitan surat kepegawaian.', 'users', 'bg-[#e0e7ff] text-[#4338ca]'],
        ['Mahasiswa', '1.200', 'Ajukan surat dan unduh surat milik sendiri.', 'users', 'bg-[#f1f5f9] text-[#475569]'],
        ['Admin', '6', 'Kelola pengguna, peran, dan konfigurasi surat.', 'shield', 'bg-[#e0f2fe] text-[#0369a1]'],
      ] as [$roleName, $count, $desc, $icon, $tone])
      <div class="flex flex-col justify-between rounded-xl border border-[#e5e7eb] bg-white p-4">
        <div class="flex items-start justify-between">
          <div>
            <div class="text-xs font-bold text-[#18181b]">{{ $roleName }}</div>
            <div class="mt-2 text-[28px] leading-none font-bold tracking-tight text-[#18181b]">{{ $count }}</div>
          </div>
          <span class="grid size-8 place-items-center rounded-lg {{ $tone }}">
            @include('partials.icon', ['name' => $icon, 'size' => 16])
          </span>
        </div>
        <p class="mt-3 text-xs text-[#71717a]">{{ $desc }}</p>
      </div>
    @endforeach
  </section>

  <!-- Matriks Kemampuan -->
  <section class="mt-5 overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
      <div>
        <h2 class="text-base font-bold text-[#18181b]">Akses berdasarkan peran</h2>
        <p class="mt-0.5 text-xs text-[#71717a]">Rangkuman izin utama untuk setiap peran di SIDedes.</p>
      </div>
      <a href="{{ $manageUsersUrl }}"
        class="inline-flex min-h-9 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-3.5 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
        @include('partials.icon', ['name' => 'users', 'size' => 15])
        <span>Kelola akses pengguna</span>
      </a>
    </div>

    <div class="overflow-x-auto border-t border-[#f1f5f9]">
      <table class="w-full text-left text-sm">
        <thead class="bg-[#f8fafc] text-[11px] font-semibold tracking-wider text-[#71717a] uppercase">
          <tr>
            <th class="px-5 py-3">Kemampuan</th>
            <th class="px-5 py-3">BAAK</th>
            <th class="px-5 py-3">HRD</th>
            <th class="px-5 py-3">Mahasiswa</th>
            <th class="px-5 py-3">Admin</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#f1f5f9]">
          @foreach([
              ['Proses surat akademik', [true, false, false, false]],
              ['Proses surat kepegawaian', [false, true, false, false]],
              ['Ajukan dan unduh surat pribadi', [false, false, true, false]],
              ['Kelola pengguna dan penugasan peran', [false, false, false, true]],
              ['Kelola konfigurasi dan lihat log aktivitas', [false, false, false, true]],
            ] as [$capability, $perms])
            <tr class="hover:bg-slate-50/70">
              <td class="px-5 py-3.5 font-semibold text-[#18181b]">{{ $capability }}</td>
              @foreach($perms as $allowed)
                <td class="px-5 py-3.5">
                  @if($allowed)
                    <span
                      class="inline-flex rounded-md bg-[#dcfce7] px-2.5 py-0.5 text-[11px] font-semibold text-[#166534]">Diizinkan</span>
                  @else
                    <span class="text-xs text-[#71717a]">Tidak</span>
                  @endif
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="border-t border-[#f1f5f9] px-5 py-3 text-xs text-[#71717a]">
      Pengguna dihitung berdasarkan peran utama.
    </div>
  </section>
@endsection