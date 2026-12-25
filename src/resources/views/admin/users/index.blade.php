@extends('layouts.sidedes', ['title' => 'Pengguna · SIDedes', 'breadcrumb' => 'Pengguna'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $tab = request()->query('tab', 'active'); // 'active' | 'pending'
    $invited = request()->boolean('invited');
    $search = trim((string) request()->query('q', ''));
    $roleFilter = request()->query('filter_role', 'Semua peran');

    $baseUrl = $isPreview ? url('/preview/admin/users') : url('/admin/users');
    $inviteUrl = ($isPreview ? url('/preview/admin/users/invite') : url('/admin/users/invite'))
      . ($isPreview ? '?role=ADMIN' : '');

    $tabLink = static fn(array $params): string => $baseUrl . '?' . http_build_query(
      array_merge($isPreview ? ['role' => 'ADMIN'] : [], $params)
    );

    $roleBadge = [
      'HRD' => 'bg-[#e0e7ff] text-[#3730a3]',
      'BAAK' => 'bg-[#f3e8ff] text-[#6b21a8]',
      'Mahasiswa' => 'bg-[#f1f5f9] text-[#475569]',
      'Admin' => 'bg-[#dcfce7] text-[#166534]',
    ];

    $activeUsers = collect([
      ['id' => 'USR-0108', 'name' => 'Rafi Akbar', 'email' => 'rafi.akbar@example.org', 'role' => 'HRD', 'status' => 'Aktif'],
      ['id' => 'USR-0109', 'name' => 'Sari Wulandari', 'email' => 'sari.wulandari@example.org', 'role' => 'BAAK', 'status' => 'Aktif'],
      ['id' => 'USR-0110', 'name' => 'Dimas Pratama', 'email' => 'dimas.pratama@example.org', 'role' => 'HRD', 'status' => 'Aktif'],
      ['id' => 'USR-0111', 'name' => 'Nadia Putri', 'email' => 'nadia.putri@example.org', 'role' => 'Mahasiswa', 'status' => 'Aktif'],
      ['id' => 'USR-0112', 'name' => 'Ayu Rahmawati', 'email' => 'ayu.rahmawati@example.org', 'role' => 'Admin', 'status' => 'Aktif'],
    ])->filter(static function (array $user) use ($search, $roleFilter): bool {
      $matchQuery = $search === '' || str_contains(
        mb_strtolower($user['name'] . ' ' . $user['email']),
        mb_strtolower($search)
      );
      $matchRole = $roleFilter === 'Semua peran' || mb_strtolower($user['role']) === mb_strtolower($roleFilter);

      return $matchQuery && $matchRole;
    })->values();

    $pendingInvites = collect([
      ['name' => 'Mira Anggraini', 'email' => 'mira.anggraini@example.org', 'role' => 'BAAK', 'sent_at' => '23 Des 2026', 'status' => 'Menunggu'],
      ['name' => 'Fahri Utama', 'email' => 'fahri.utama@example.org', 'role' => 'HRD', 'sent_at' => '22 Des 2026', 'status' => 'Menunggu'],
      ['name' => 'Dewi Kusuma', 'email' => 'dewi.kusuma@example.org', 'role' => 'Mahasiswa', 'sent_at' => '22 Des 2026', 'status' => 'Menunggu'],
      ['name' => 'Rahma Sari', 'email' => 'rahma.sari@example.org', 'role' => 'Mahasiswa', 'sent_at' => '21 Des 2026', 'status' => 'Menunggu'],
      ['name' => 'Yusuf Hakim', 'email' => 'yusuf.hakim@example.org', 'role' => 'BAAK', 'sent_at' => '21 Des 2026', 'status' => 'Menunggu'],
    ]);

    $pendingTotal = $invited ? 8 : 7;
  @endphp

  {{-- Header --}}
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / ADMIN / PENGGUNA</p>
      <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">
        {{ $tab === 'pending' ? 'Undangan tertunda' : 'Pengguna' }}
      </h1>
      <p class="mt-1 text-sm text-[#71717a]">
        {{ $tab === 'pending'
    ? 'Pantau undangan yang belum diterima dan kirim ulang bila diperlukan.'
    : 'Kelola akun SIDedes dan tinjau peran yang diberikan kepada pengguna.' }}
      </p>
    </div>

    <a href="{{ $inviteUrl }}"
      class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
      @include('partials.icon', ['name' => 'users', 'size' => 16])
      <span>Undang pengguna</span>
    </a>
  </div>

  @if ($tab === 'active')
    {{-- 3 Kartu Statistik --}}
    <section class="mt-5 grid grid-cols-1 gap-3.5 sm:grid-cols-3">
      <div class="flex items-start justify-between rounded-xl border border-[#e5e7eb] bg-white p-4">
        <div>
          <div class="text-xs font-medium text-[#71717a]">Pengguna aktif</div>
          <div class="mt-2.5 text-[28px] leading-none font-bold tracking-tight text-[#18181b]">1.248</div>
        </div>
        <span class="grid size-8 place-items-center rounded-lg bg-[#f3e8ff] text-[#6b21a8]">
          @include('partials.icon', ['name' => 'users', 'size' => 16])
        </span>
      </div>

      <div class="flex items-start justify-between rounded-xl border border-[#e5e7eb] bg-white p-4">
        <div>
          <div class="text-xs font-medium text-[#71717a]">Undangan tertunda</div>
          <div class="mt-2.5 text-[28px] leading-none font-bold tracking-tight text-[#18181b]">{{ $pendingTotal }}</div>
        </div>
        <span class="grid size-8 place-items-center rounded-lg bg-[#fef3c7] text-[#b45309]">
          @include('partials.icon', ['name' => 'clock', 'size' => 16])
        </span>
      </div>

      <div class="flex items-start justify-between rounded-xl border border-[#e5e7eb] bg-white p-4">
        <div>
          <div class="text-xs font-medium text-[#71717a]">Peran tersedia</div>
          <div class="mt-2.5 text-[28px] leading-none font-bold tracking-tight text-[#18181b]">4</div>
        </div>
        <span class="grid size-8 place-items-center rounded-lg bg-[#e0e7ff] text-[#4338ca]">
          @include('partials.icon', ['name' => 'shield', 'size' => 16])
        </span>
      </div>
    </section>
  @elseif ($invited)
    {{-- Banner Undangan Berhasil Dikirim --}}
    <section
      class="mt-5 flex items-center gap-3.5 rounded-2xl bg-gradient-to-r from-[#2c1a47] via-[#341f54] to-[#412866] px-6 py-4 text-white">
      <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#d9f972] text-[#18181b]">
        @include('partials.icon', ['name' => 'users', 'size' => 19])
      </span>
      <div>
        <h2 class="text-base font-bold text-white">Undangan berhasil dikirim</h2>
        <p class="text-xs text-[#d4cde0]">Undangan BAAK dikirim ke mira.anggraini@example.org. Akun belum aktif.</p>
      </div>
    </section>
  @endif

  {{-- Tabel Utama --}}
  <section class="mt-5 overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
      <div class="flex flex-wrap items-center gap-2">
        <a href="{{ $tabLink(['tab' => 'active']) }}"
          class="inline-flex min-h-9 items-center gap-2 rounded-lg px-3.5 text-xs font-semibold transition {{ $tab === 'active' ? 'bg-[#d9f972] text-[#18181b]' : 'border border-[#e5e7eb] bg-white text-[#52525b] hover:bg-slate-50' }}">
          @include('partials.icon', ['name' => 'users', 'size' => 15])
          <span>Pengguna aktif</span>
        </a>

        <a href="{{ $tabLink(['tab' => 'pending']) }}"
          class="inline-flex min-h-9 items-center gap-2 rounded-lg px-3.5 text-xs font-semibold transition {{ $tab === 'pending' ? 'bg-[#d9f972] text-[#18181b]' : 'border border-[#e5e7eb] bg-white text-[#52525b] hover:bg-slate-50' }}">
          @include('partials.icon', ['name' => 'clock', 'size' => 15])
          <span>Undangan tertunda ({{ $pendingTotal }})</span>
        </a>
      </div>

      @if ($tab === 'active')
        <form method="GET" action="{{ $baseUrl }}" class="flex flex-wrap items-center gap-2">
          @if ($isPreview)
            <input type="hidden" name="role" value="ADMIN" />
          @endif

          <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau email"
            class="min-h-9 rounded-lg border border-[#e5e7eb] bg-white px-3 text-xs text-[#18181b] placeholder:text-[#71717a] focus:border-[#6b21a8] focus:outline-none" />

          <select name="filter_role" onchange="this.form.submit()"
            class="min-h-9 rounded-lg border border-[#e5e7eb] bg-white px-3 text-xs font-medium text-[#52525b] focus:border-[#6b21a8] focus:outline-none">
            @foreach (['Semua peran', 'HRD', 'BAAK', 'Mahasiswa', 'Admin'] as $option)
              <option value="{{ $option }}" @selected($roleFilter === $option)>{{ $option }}</option>
            @endforeach
          </select>
        </form>
      @endif
    </div>

    @if ($tab === 'active')
      <div class="overflow-x-auto border-t border-[#f1f5f9]">
        <table class="w-full text-left text-sm">
          <thead class="bg-[#f8fafc] text-[11px] font-semibold tracking-wider text-[#71717a] uppercase">
            <tr>
              <th class="px-5 py-3">Nama pengguna</th>
              <th class="px-5 py-3">Email akun</th>
              <th class="px-5 py-3">Peran</th>
              <th class="px-5 py-3">Status</th>
              <th class="px-5 py-3 text-right">Tindakan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#f1f5f9]">
            @forelse ($activeUsers as $user)
              @php
                $manageUrl = $isPreview
                  ? url("/preview/admin/roles/{$user['id']}/edit?role=ADMIN")
                  : url("/admin/roles/{$user['id']}/edit");
              @endphp
              <tr class="hover:bg-slate-50/70">
                <td class="px-5 py-3.5 font-semibold text-[#18181b]">{{ $user['name'] }}</td>
                <td class="px-5 py-3.5 text-xs text-[#52525b]">{{ $user['email'] }}</td>
                <td class="px-5 py-3.5">
                  <span
                    class="inline-flex rounded-md px-2.5 py-0.5 text-[11px] font-semibold {{ $roleBadge[$user['role']] ?? 'bg-slate-100 text-slate-700' }}">
                    {{ $user['role'] }}
                  </span>
                </td>
                <td class="px-5 py-3.5">
                  <span class="inline-flex rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-xs font-semibold text-[#166534]">
                    {{ $user['status'] }}
                  </span>
                </td>
                <td class="px-5 py-3.5 text-right">
                  <a href="{{ $manageUrl }}"
                    class="inline-flex items-center gap-1 text-xs font-semibold text-[#6b21a8] hover:underline">
                    <span>Kelola akses</span>
                    <span aria-hidden="true">&rsaquo;</span>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-5 py-8 text-center text-xs text-[#71717a]">
                  Tidak ada pengguna yang cocok dengan filter saat ini.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="flex items-center justify-between border-t border-[#f1f5f9] px-5 py-3 text-xs text-[#71717a]">
        <span>Menampilkan 1–{{ $activeUsers->count() }} dari 1.248 pengguna aktif</span>
      </div>
    @else
      <div class="overflow-x-auto border-t border-[#f1f5f9]">
        <table class="w-full text-left text-sm">
          <thead class="bg-[#f8fafc] text-[11px] font-semibold tracking-wider text-[#71717a] uppercase">
            <tr>
              <th class="px-5 py-3">Nama penerima</th>
              <th class="px-5 py-3">Email undangan</th>
              <th class="px-5 py-3">Peran</th>
              <th class="px-5 py-3">Dikirim</th>
              <th class="px-5 py-3">Status</th>
              <th class="px-5 py-3 text-right">Tindakan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#f1f5f9]">
            @forelse ($pendingInvites as $invite)
              <tr class="hover:bg-slate-50/70">
                <td class="px-5 py-3.5 font-semibold text-[#18181b]">{{ $invite['name'] }}</td>
                <td class="px-5 py-3.5 text-xs text-[#52525b]">{{ $invite['email'] }}</td>
                <td class="px-5 py-3.5">
                  <span
                    class="inline-flex rounded-md px-2.5 py-0.5 text-[11px] font-semibold {{ $roleBadge[$invite['role']] ?? 'bg-slate-100 text-slate-700' }}">
                    {{ $invite['role'] }}
                  </span>
                </td>
                <td class="px-5 py-3.5 text-xs text-[#52525b]">{{ $invite['sent_at'] }}</td>
                <td class="px-5 py-3.5">
                  <span class="inline-flex rounded-full bg-[#fef3c7] px-2.5 py-0.5 text-xs font-semibold text-[#b45309]">
                    {{ $invite['status'] }}
                  </span>
                </td>
                <td class="px-5 py-3.5 text-right text-xs text-[#71717a]">
                  {{-- Hubungkan ke aksi kirim ulang / batalkan undangan bila sudah tersedia --}}
                  Menunggu respons
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-5 py-8 text-center text-xs text-[#71717a]">
                  Tidak ada undangan tertunda.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="flex items-center justify-between border-t border-[#f1f5f9] px-5 py-3 text-xs text-[#71717a]">
        <span>Menampilkan 1–{{ $pendingInvites->count() }} dari {{ $pendingTotal }} undangan tertunda</span>
      </div>
    @endif
  </section>
@endsection