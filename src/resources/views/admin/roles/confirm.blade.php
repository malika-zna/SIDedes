@extends('layouts.sidedes', ['title' => 'Konfirmasi perubahan akses · SIDedes', 'breadcrumb' => 'Peran & akses'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $uid = $targetId ?? 'USR-0108';
    $newRole = request()->query('new_role', 'BAAK');
    $reason = request()->query('reason', 'Rafi berpindah tugas ke unit akademik.');
    $backEditUrl = $isPreview ? url("/preview/admin/roles/{$uid}/edit?role=ADMIN") : url("/admin/roles/{$uid}/edit");
    $saveUrl = $isPreview ? url("/preview/admin/roles/{$uid}/updated") : url("/admin/roles/{$uid}/updated");
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / ADMIN / PERAN &amp; AKSES</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Konfirmasi perubahan akses</h1>
    <p class="mt-1 text-sm text-[#71717a]">Pastikan peran baru dan dampaknya sudah sesuai dengan tanggung jawab pengguna.
    </p>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
    <section class="rounded-xl border border-[#e5e7eb] bg-white p-6">
      <h2 class="text-base font-bold text-[#18181b]">Ganti peran Rafi Akbar?</h2>
      <p class="mt-0.5 text-xs text-[#71717a]">Setelah disimpan, peran utama akun akan berubah dari HRD menjadi
        {{ $newRole }}.</p>

      <div class="mt-4 grid grid-cols-1 gap-3.5 sm:grid-cols-2">
        <div class="rounded-xl border border-[#e5e7eb] bg-[#fafafa] p-4">
          <div class="text-[11px] text-[#71717a]">Sebelum</div>
          <span
            class="mt-1.5 inline-flex rounded-md bg-[#e0e7ff] px-2.5 py-0.5 text-xs font-bold text-[#3730a3]">HRD</span>
        </div>

        <div class="rounded-xl border border-[#bbf7d0] bg-[#f0fdf4] p-4">
          <div class="text-[11px] text-[#15803d]">Sesudah</div>
          <span
            class="mt-1.5 inline-flex rounded-md bg-[#f3e8ff] px-2.5 py-0.5 text-xs font-bold text-[#6b21a8]">{{ $newRole }}</span>
        </div>
      </div>

      <div class="mt-4">
        <div class="text-[11px] text-[#71717a]">Alasan perubahan</div>
        <div class="mt-0.5 text-xs font-bold text-[#18181b]">{{ $reason }}</div>
      </div>

      <div class="mt-4 space-y-2.5">
        <div class="rounded-xl border border-[#fde68a] bg-[#fffbeb] p-3.5">
          <div class="flex items-center gap-2 text-xs font-bold text-[#18181b]">
            @include('partials.icon', ['name' => 'shield', 'size' => 14])
            <span>Akses HRD akan dicabut</span>
          </div>
          <p class="mt-1 text-xs text-[#52525b]">Pengguna tidak lagi dapat meninjau permohonan atau menerbitkan surat
            kepegawaian.</p>
        </div>

        <div class="rounded-xl border border-[#e5e7eb] bg-[#f8fafc] p-3.5">
          <div class="flex items-center gap-2 text-xs font-bold text-[#18181b]">
            @include('partials.icon', ['name' => 'clock', 'size' => 14])
            <span>Perubahan dicatat</span>
          </div>
          <p class="mt-1 text-xs text-[#52525b]">Log aktivitas mencatat akun yang diubah, peran sebelum dan sesudah, serta
            Admin yang menyimpan.</p>
        </div>
      </div>

      <form method="{{ $isPreview ? 'GET' : 'POST' }}" action="{{ $saveUrl }}"
        class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#f1f5f9] pt-4">
        @if($isPreview)
          <input type="hidden" name="role" value="ADMIN" />
          <input type="hidden" name="new_role" value="{{ $newRole }}" />
          <input type="hidden" name="reason" value="{{ $reason }}" />
        @else
          @csrf
        @endif

        <a href="{{ $backEditUrl }}"
          class="inline-flex min-h-10 items-center rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
          Kembali ke pengaturan
        </a>

        <button type="submit"
          class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
          @include('partials.icon', ['name' => 'shield', 'size' => 15])
          <span>Simpan perubahan</span>
        </button>
      </form>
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

      <div class="mt-4 border-t border-[#f1f5f9] pt-3">
        <span
          class="inline-flex rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-xs font-semibold text-[#166534]">Aktif</span>
      </div>
    </aside>
  </div>
@endsection