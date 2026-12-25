@extends('layouts.sidedes', ['title' => 'Undang pengguna · SIDedes', 'breadcrumb' => 'Pengguna'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $cancelUrl = $isPreview ? url('/preview/admin/users?role=ADMIN') : url('/admin/users');
    $submitUrl = $isPreview ? url('/preview/admin/users') : url('/admin/users/invite');
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">SIDEDES / ADMIN / PENGGUNA</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Undang pengguna</h1>
    <p class="mt-1 text-sm text-[#71717a]">Kirim undangan melalui email dan tentukan peran yang akan diterima pengguna.
    </p>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
    <section class="rounded-xl border border-[#e5e7eb] bg-white p-6">
      <form method="{{ $isPreview ? 'GET' : 'POST' }}" action="{{ $submitUrl }}">
        @if($isPreview)
          <input type="hidden" name="role" value="ADMIN" />
          <input type="hidden" name="tab" value="pending" />
          <input type="hidden" name="invited" value="1" />
        @else
          @csrf
        @endif

        <h2 class="text-base font-bold text-[#18181b]">Informasi penerima</h2>
        <p class="mt-0.5 text-xs text-[#71717a]">Periksa alamat email dan peran sebelum mengirim undangan.</p>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="block text-xs font-semibold text-[#18181b]">Nama lengkap <span
                class="text-red-500">*</span></label>
            <input type="text" name="name" value="Mira Anggraini" required
              class="mt-1.5 min-h-10 w-full rounded-lg border border-[#e5e7eb] bg-white px-3.5 text-xs font-medium text-[#18181b] focus:border-[#6b21a8] focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#18181b]">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="mira.anggraini@example.org" required
              class="mt-1.5 min-h-10 w-full rounded-lg border border-[#e5e7eb] bg-white px-3.5 text-xs font-medium text-[#18181b] focus:border-[#6b21a8] focus:outline-none" />
          </div>
        </div>

        <hr class="my-5 border-[#f1f5f9]" />

        <h2 class="text-base font-bold text-[#18181b]">Tentukan akses</h2>
        <p class="mt-0.5 text-xs text-[#71717a]">Pengguna mendapat akses setelah menerima undangan.</p>

        <div class="mt-4">
          <label class="block text-xs font-semibold text-[#18181b]">Peran awal <span class="text-red-500">*</span></label>
          <select name="invited_role"
            class="mt-1.5 min-h-10 w-full rounded-lg border border-[#e5e7eb] bg-white px-3.5 text-xs font-semibold text-[#18181b] focus:border-[#6b21a8] focus:outline-none">
            <option value="BAAK" selected>BAAK</option>
            <option value="HRD">HRD</option>
            <option value="Mahasiswa">Mahasiswa</option>
            <option value="Admin">Admin</option>
          </select>
          <p class="mt-1.5 text-[11px] text-[#71717a]">Pilih peran sesuai tanggung jawab pengguna.</p>
        </div>

        <div class="mt-4 rounded-xl border border-[#e5e7eb] bg-[#f8fafc] p-3.5">
          <div class="flex items-center gap-2 text-xs font-bold text-[#18181b]">
            @include('partials.icon', ['name' => 'shield', 'size' => 15])
            <span>Akses untuk peran BAAK</span>
          </div>
          <p class="mt-1 text-xs text-[#71717a]">Meninjau pengajuan mahasiswa, meminta revisi, dan menerbitkan surat
            akademik.</p>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#f1f5f9] pt-4">
          <a href="{{ $cancelUrl }}"
            class="inline-flex min-h-10 items-center rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
            Batal
          </a>

          <button type="submit"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
            @include('partials.icon', ['name' => 'users', 'size' => 15])
            <span>Kirim undangan</span>
          </button>
        </div>
      </form>
    </section>

    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">SETELAH DIKIRIM</p>
      <h3 class="mt-1 text-base font-bold text-[#18181b]">Cara kerja undangan</h3>
      <p class="mt-1 text-xs leading-relaxed text-[#71717a]">Admin dapat memantau undangan dari tab Undangan tertunda.</p>

      <div class="mt-4 space-y-3">
        <div class="rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-3">
          <div class="text-[11px] text-[#71717a]">1. Undangan terkirim</div>
          <div class="mt-0.5 text-xs font-bold text-[#18181b]">Penerima mendapat tautan aktivasi melalui email.</div>
        </div>
        <div class="rounded-xl border border-[#f1f5f9] bg-[#f8fafc] p-3">
          <div class="text-[11px] text-[#71717a]">2. Akun aktif</div>
          <div class="mt-0.5 text-xs font-bold text-[#18181b]">Akses BAAK berlaku setelah penerima mengaktifkan akun.
          </div>
        </div>
      </div>
    </aside>
  </div>
@endsection