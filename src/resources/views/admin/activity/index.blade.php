@extends('layouts.sidedes', ['title' => 'Log aktivitas · SIDedes', 'breadcrumb' => 'Log aktivitas'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $typeFilter = request()->query('type', 'all'); // 'all' | 'invite' | 'role'
    $selectedId = request()->query('selected', $typeFilter === 'invite' ? 'ACT-02' : 'ACT-01');

    $baseUrl = $isPreview ? url('/preview/admin/activity') : url('/admin/activity');
    $buildUrl = static fn(array $params): string => $baseUrl . '?' . http_build_query(
      array_merge($isPreview ? ['role' => 'ADMIN'] : [], $params)
    );

    $allActivities = collect([
      [
        'id' => 'ACT-01',
        'kind' => 'role',
        'icon' => 'shield',
        'title' => 'Peran pengguna diubah',
        'category' => 'Peran & akses',
        'actor_name' => 'Ayu Rahmawati',
        'actor_role' => 'Admin',
        'target_name' => 'Rafi Akbar',
        'target_sub' => 'USR-0108',
        'date' => '23 Desember 2026',
        'detail_title' => 'Perubahan peran Rafi Akbar',
        'reason' => 'Rafi berpindah tugas ke unit akademik.',
        'panel_heading' => 'Pelaku dan akun terdampak',
        'panel_second_label' => 'Akun terdampak',
      ],
      [
        'id' => 'ACT-02',
        'kind' => 'invite',
        'icon' => 'users',
        'title' => 'Undangan pengguna dikirim',
        'category' => 'Undangan',
        'actor_name' => 'Ayu Rahmawati',
        'actor_role' => 'Admin',
        'target_name' => 'Mira Anggraini',
        'target_sub' => 'mira.anggraini@example.org',
        'date' => '23 Desember 2026',
        'detail_title' => 'Undangan Mira Anggraini',
        'reason' => null,
        'panel_heading' => 'Pelaku dan penerima',
        'panel_second_label' => 'Penerima undangan',
      ],
    ]);

    $activities = $typeFilter === 'all'
      ? $allActivities
      : $allActivities->where('kind', $typeFilter)->values();

    $selected = $activities->firstWhere('id', $selectedId) ?? $activities->first();
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / ADMIN / LOG AKTIVITAS</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Log aktivitas</h1>
    <p class="mt-1 text-sm text-[#71717a]">
      Tinjau siapa yang mengirim undangan atau mengubah hak akses, dan akun mana yang terdampak.
    </p>
  </div>

  {{-- Tabel Riwayat Aktivitas Admin --}}
  <section class="mt-5 overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
      <div>
        <h2 class="text-base font-bold text-[#18181b]">Riwayat aktivitas Admin</h2>
        <p class="mt-0.5 text-xs text-[#71717a]">
          {{ match ($typeFilter) {
    'invite' => 'Riwayat pengiriman undangan pengguna.',
    'role' => 'Riwayat perubahan peran pengguna.',
    default => 'Undangan pengguna dan perubahan peran.',
  } }}
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <form method="GET" action="{{ $baseUrl }}">
          @if ($isPreview)
            <input type="hidden" name="role" value="ADMIN" />
          @endif

          <select name="type" onchange="this.form.submit()"
            class="min-h-9 rounded-lg border border-[#e5e7eb] bg-white px-3 text-xs font-semibold text-[#18181b] focus:border-[#6b21a8] focus:outline-none">
            <option value="all" @selected($typeFilter === 'all')>&rsaquo; Semua jenis aktivitas</option>
            <option value="invite" @selected($typeFilter === 'invite')>&rsaquo; Jenis: Undangan</option>
            <option value="role" @selected($typeFilter === 'role')>&rsaquo; Jenis: Peran &amp; akses</option>
          </select>
        </form>

        <div
          class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-[#e5e7eb] bg-white px-3 text-xs font-medium text-[#52525b]">
          @include('partials.icon', ['name' => 'file', 'size' => 14])
          <span>23 Desember 2026</span>
        </div>
      </div>
    </div>

    <div class="overflow-x-auto border-t border-[#f1f5f9]">
      <table class="w-full text-left text-sm">
        <thead class="bg-[#f8fafc] text-[11px] font-semibold tracking-wider text-[#71717a] uppercase">
          <tr>
            <th class="px-5 py-3">Aktivitas</th>
            <th class="px-5 py-3">Pelaku</th>
            <th class="px-5 py-3">Akun terdampak</th>
            <th class="px-5 py-3">Perubahan</th>
            <th class="px-5 py-3 text-right">Tanggal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#f1f5f9]">
          @forelse ($activities as $activity)
            @php
              $isRowSelected = $selected && $selected['id'] === $activity['id'];
              $rowUrl = $buildUrl(['type' => $typeFilter, 'selected' => $activity['id']]);
            @endphp
            <tr onclick="window.location.assign(@js($rowUrl))"
              class="cursor-pointer transition {{ $isRowSelected ? 'bg-[#faf5ff]' : 'hover:bg-slate-50/70' }}">
              <td class="px-5 py-3.5">
                <div class="flex items-center gap-3">
                  <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[#f3e8ff] text-[#6b21a8]">
                    @include('partials.icon', ['name' => $activity['icon'], 'size' => 15])
                  </span>
                  <div>
                    <div class="text-xs font-bold text-[#18181b]">{{ $activity['title'] }}</div>
                    <div class="text-[11px] text-[#71717a]">{{ $activity['category'] }}</div>
                  </div>
                </div>
              </td>
              <td class="px-5 py-3.5">
                <div class="text-xs font-bold text-[#18181b]">{{ $activity['actor_name'] }}</div>
                <div class="text-[11px] text-[#71717a]">{{ $activity['actor_role'] }}</div>
              </td>
              <td class="px-5 py-3.5">
                <div class="text-xs font-bold text-[#18181b]">{{ $activity['target_name'] }}</div>
                <div class="text-[11px] text-[#71717a]">{{ $activity['target_sub'] }}</div>
              </td>
              <td class="px-5 py-3.5">
                @if ($activity['kind'] === 'role')
                  <div class="inline-flex items-center gap-1.5 text-xs font-bold">
                    <span class="rounded-md bg-[#e0e7ff] px-2 py-0.5 text-[11px] text-[#3730a3]">HRD</span>
                    <span class="text-[#71717a]" aria-hidden="true">&rarr;</span>
                    <span class="rounded-md bg-[#f3e8ff] px-2 py-0.5 text-[11px] text-[#6b21a8]">BAAK</span>
                  </div>
                @else
                  <div class="text-xs font-semibold text-[#18181b]">Undangan peran BAAK dikirim</div>
                  <div class="text-[11px] text-[#71717a]">Menunggu penerimaan</div>
                @endif
              </td>
              <td class="px-5 py-3.5 text-right text-xs text-[#52525b]">{{ $activity['date'] }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-5 py-8 text-center text-xs text-[#71717a]">
                Belum ada aktivitas untuk filter yang dipilih.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="flex items-center justify-between border-t border-[#f1f5f9] px-5 py-3 text-xs text-[#71717a]">
      <span>
        Menampilkan {{ $activities->count() }} aktivitas
        @if ($typeFilter === 'invite')
          undangan
        @elseif ($typeFilter === 'role')
          peran &amp; akses
        @endif
      </span>
    </div>
  </section>

  {{-- Panel Rincian Aktivitas Terpilih --}}
  @if ($selected)
    <section class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-2">
      <div class="rounded-xl border border-[#e5e7eb] bg-white p-5">
        <p class="text-[11px] font-bold tracking-[.1em] text-[#6b21a8] uppercase">Rincian aktivitas terpilih</p>
        <h3 class="mt-1 text-base font-bold text-[#18181b]">{{ $selected['detail_title'] }}</h3>

        @if ($selected['kind'] === 'role')
          <dl class="mt-4 space-y-3 text-xs">
            <div class="flex items-center justify-between gap-4">
              <dt class="text-[#71717a]">Sebelum</dt>
              <dd class="rounded-md bg-[#e0e7ff] px-2.5 py-0.5 font-semibold text-[#3730a3]">HRD</dd>
            </div>
            <div class="flex items-center justify-between gap-4">
              <dt class="text-[#71717a]">Sesudah</dt>
              <dd class="rounded-md bg-[#f3e8ff] px-2.5 py-0.5 font-semibold text-[#6b21a8]">BAAK</dd>
            </div>
            <div class="border-t border-[#f1f5f9] pt-3">
              <dt class="text-[#71717a]">Alasan perubahan</dt>
              <dd class="mt-1 font-medium text-[#18181b]">{{ $selected['reason'] ?? '-' }}</dd>
            </div>
          </dl>
        @else
          <dl class="mt-4 space-y-3 text-xs">
            <div class="flex items-center justify-between gap-4">
              <dt class="text-[#71717a]">Peran yang ditetapkan</dt>
              <dd class="rounded-md bg-[#f3e8ff] px-2.5 py-0.5 font-semibold text-[#6b21a8]">BAAK</dd>
            </div>
            <div class="flex items-center justify-between gap-4">
              <dt class="text-[#71717a]">Status undangan</dt>
              <dd class="rounded-full bg-[#fef3c7] px-2.5 py-0.5 font-semibold text-[#b45309]">Menunggu penerimaan</dd>
            </div>
            <div class="border-t border-[#f1f5f9] pt-3">
              <dt class="text-[#71717a]">Email penerima</dt>
              <dd class="mt-1 font-medium text-[#18181b]">{{ $selected['target_sub'] }}</dd>
            </div>
          </dl>
        @endif
      </div>

      <div class="rounded-xl border border-[#e5e7eb] bg-white p-5">
        <p class="text-[11px] font-bold tracking-[.1em] text-[#71717a] uppercase">Informasi pencatatan</p>
        <h3 class="mt-1 text-base font-bold text-[#18181b]">{{ $selected['panel_heading'] }}</h3>

        <dl class="mt-4 space-y-3 text-xs">
          <div>
            <dt class="text-[#71717a]">Pelaku</dt>
            <dd class="mt-0.5 font-semibold text-[#18181b]">
              {{ $selected['actor_name'] }} &middot; {{ $selected['actor_role'] }}
            </dd>
          </div>
          <div>
            <dt class="text-[#71717a]">{{ $selected['panel_second_label'] }}</dt>
            <dd class="mt-0.5 font-semibold text-[#18181b]">
              {{ $selected['kind'] === 'role'
        ? "{$selected['target_name']} · {$selected['target_sub']}"
        : $selected['target_name'] }}
            </dd>
          </div>
          <div>
            <dt class="text-[#71717a]">
              Tanggal {{ $selected['kind'] === 'role' ? 'perubahan' : 'pengiriman' }}
            </dt>
            <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $selected['date'] }}</dd>
          </div>
        </dl>
      </div>
    </section>
  @endif
@endsection