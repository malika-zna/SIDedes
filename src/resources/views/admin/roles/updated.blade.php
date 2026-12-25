@extends('layouts.sidedes', ['title' => 'Akses diperbarui · SIDedes', 'breadcrumb' => 'Peran & akses'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $user = auth()->user() ?? ($previewUser ?? null);
    $uid = $targetId ?? 'USR-0108';
    $newRole = request()->query('new_role', 'BAAK');
    $reason = request()->query('reason', 'Rafi berpindah tugas ke unit akademik.');
    $usersUrl = $isPreview ? url('/preview/admin/users?role=ADMIN') : url('/admin/users');
    $activityUrl = $isPreview ? url('/preview/admin/activity?role=ADMIN') : url('/admin/activity');
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / ADMIN / PERAN &amp; AKSES</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Akses diperbarui</h1>
    <p class="mt-1 text-sm text-[#71717a]">Perubahan peran telah tersimpan dan berlaku untuk pengguna yang dipilih.</p>
  </div>

  <!-- Banner Ungu -->
  <section
    class="mt-5 flex items-center gap-3.5 rounded-2xl bg-gradient-to-r from-[#2c1a47] via-[#341f54] to-[#412866] px-6 py-4 text-white">
    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#d9f972] text-[#18181b]">
      @include('partials.icon', ['name' => 'shield', 'size' => 19])
    </span>
    <div>
      <h2 class="text-base font-bold text-white">Peran Rafi Akbar kini {{ $newRole }}</h2>
      <p class="text-xs text-[#d4cde0]">Akses HRD sudah dicabut. Rafi kini dapat mengelola surat akademik.</p>
    </div>
  </section>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
    <section class="rounded-xl border border-[#e5e7eb] bg-white p-6">
      <h3 class="text-base font-bold text-[#18181b]">Rincian perubahan</h3>
      <p class="mt-0.5 text-xs text-[#71717a]">Perubahan atas akun {{ $uid }} telah dicatat di log aktivitas.</p>

      <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <div class="text-[11px] text-[#71717a]">Peran sebelumnya</div>
          <div class="mt-0.5 text-xs font-bold text-[#18181b]">HRD</div>
        </div>
        <div>
          <div class="text-[11px] text-[#71717a]">Peran sekarang</div>
          <div class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $newRole }}</div>
        </div>
        <div>
          <div class="text-[11px] text-[#71717a]">Diubah oleh</div>
          <div class="mt-0.5 text-xs font-bold text-[#18181b]">{{ ($user?->name ?? 'Ayu Rahmawati') . ' · Admin' }}</div>
        </div>
        <div>
          <div class="text-[11px] text-[#71717a]">Tanggal</div>
          <div class="mt-0.5 text-xs font-bold text-[#18181b]">23 Desember 2026</div>
        </div>
      </div>

      <div class="mt-4">
        <div class="text-[11px] text-[#71717a]">Alasan perubahan</div>
        <div class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $reason }}</div>
      </div>

      <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#f1f5f9] pt-4">
        <a href="{{ $usersUrl }}"
          class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
          @include('partials.icon', ['name' => 'users', 'size' => 15])
          <span>Kembali ke pengguna</span>
        </a>

        <a href="{{ $activityUrl }}"
          class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
          @include('partials.icon', ['name' => 'clock', 'size' => 15])
          <span>Lihat log aktivitas</span>
        </a>
      </div>
    </section>

    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">AKUN PENGGUNA</p>
      <h3 class="mt-1 text-base font-bold text-[#18181b]">Rafi Akbar</h3>
      <p class="text-xs text-[#71717a]">Staf administrasi</p>

      <dl class="mt-4 space-y-3 text-xs">
        <div>
          <dt class="text-[#71717a]">Email akun</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">rafi.akbar@example.org</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">ID pengguna</dt>
          <dd class="mt-0.5 font-bold text-[#18181b]">{{ $uid }}</dd>
        </div>
      </dl>

      <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-[#f1f5f9] pt-3">
        <span
          class="inline-flex rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-xs font-semibold text-[#166534]">Aktif</span>
        <span class="text-[11px] text-[#71717a]">Peran utama</span>
        <span
          class="inline-flex rounded-md bg-[#f3e8ff] px-2 py-0.5 text-[11px] font-bold text-[#6b21a8]">{{ $newRole }}</span>
      </div>
    </aside>
  </div>
@endsection