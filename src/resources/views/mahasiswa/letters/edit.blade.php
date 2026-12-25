@extends('layouts.sidedes', ['title' => 'Perbaiki Pengajuan · SIDedes', 'breadcrumb' => 'Pengajuan saya'])

@section('content')
  @php $user = auth()->user() ?? ($previewUser ?? null); @endphp

  <div>
    <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">PENGAJUAN SAYA / PERBAIKAN</p>
    <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Perbaiki pengajuan</h1>
    <p class="mt-1 text-sm text-[#71717a]">Lengkapi Keterangan tambahan sesuai catatan BAAK. Isian sebelumnya tetap tersimpan.</p>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <form method="POST" action="{{ route('letters.update', $letter->id ?? 1) }}" class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
      @csrf
      @method('PUT')

      <!-- Header Ungu -->
      <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-[#2c1a47] to-[#412866] px-6 py-4 text-white">
        <div class="flex items-center gap-3">
          <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-white/15">
            @include('partials.icon', ['name' => 'file', 'size' => 18])
          </span>
          <div>
            <h2 class="text-base font-bold">{{ $letter->title ?? 'Surat Aktif Kuliah' }}</h2>
            <p class="text-xs text-[#d4cde0]">{{ $letter->number ?? 'AKD-2026-048' }}</p>
          </div>
        </div>
        <span class="rounded-full bg-[#e0e7ff] px-3 py-1 text-xs font-semibold text-[#3730a3]">Perlu revisi</span>
      </div>

      <div class="p-6">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-base font-bold text-[#18181b]">Data mahasiswa</h3>
            <p class="mt-0.5 text-xs text-[#71717a]">Data di bawah ini diambil dari profil akademik Anda.</p>
          </div>
          <span class="rounded-full bg-[#f3e8ff] px-3 py-1 text-[11px] font-semibold text-[#6b21a8]">Terisi otomatis</span>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="block text-xs font-semibold text-[#18181b]">Nama lengkap</label>
            <div class="mt-1.5 flex min-h-10 items-center rounded-lg border border-[#e5e7eb] bg-[#f8fafc] px-3 text-sm text-[#52525b]">{{ $user?->name ?? 'Nadia Putri' }}</div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#18181b]">NIM</label>
            <div class="mt-1.5 flex min-h-10 items-center rounded-lg border border-[#e5e7eb] bg-[#f8fafc] px-3 text-sm text-[#52525b]">{{ $user?->nim ?? '23104027' }}</div>
          </div>
        </div>

        <div class="mt-6 border-t border-[#f1f5f9] pt-5">
          <h3 class="text-base font-bold text-[#18181b]">Keperluan surat</h3>
          <p class="mt-0.5 text-xs text-[#71717a]">Kolom bertanda * wajib diisi untuk mengirim perbaikan.</p>

          <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label class="block text-xs font-semibold text-[#18181b]">Kategori keperluan *</label>
              <input type="text" name="purpose" value="{{ old('purpose', $letter->purpose ?? 'Beasiswa') }}" required
                class="mt-1.5 min-h-10 w-full rounded-lg border border-[#e5e7eb] bg-white px-3 text-sm text-[#18181b]" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-[#18181b]">Ditujukan kepada *</label>
              <input type="text" name="recipient" value="{{ old('recipient', $letter->recipient ?? 'Panitia Seleksi Beasiswa') }}" required
                class="mt-1.5 min-h-10 w-full rounded-lg border border-[#e5e7eb] bg-white px-3 text-sm text-[#18181b]" />
            </div>
          </div>

          <div class="mt-4">
            <label class="block text-xs font-semibold text-[#18181b]">Keterangan tambahan *</label>
            <div class="mt-1.5 rounded-lg border border-[#c7d2fe] bg-[#eef2ff] p-3 text-xs text-[#3730a3]">
              <strong>Catatan BAAK:</strong> {{ $letter->note ?? 'Tambahkan nama program beasiswa dan batas pengumpulan pada kolom Keterangan tambahan, lalu kirim ulang pengajuan.' }}
            </div>
            <textarea name="detail" rows="3" required
              class="mt-2.5 w-full rounded-lg border border-[#e5e7eb] bg-white p-3 text-sm text-[#18181b]">{{ old('detail', $letter->detail ?? 'Persyaratan administrasi pendaftaran beasiswa.') }}</textarea>
          </div>

          <label class="mt-4 flex cursor-pointer items-center gap-2.5 text-xs text-[#52525b]">
            <input type="checkbox" required checked class="size-4 rounded accent-[#15803d]" />
            <span>Saya telah memeriksa data dan menyatakan informasi di atas benar.</span>
          </label>
        </div>

        <div class="mt-6 flex items-center justify-between border-t border-[#f1f5f9] pt-5">
          <a href="{{ route('letters.show', $letter->id ?? 1) }}"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
            ← Kembali ke status
          </a>
          <button type="submit"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
            Kirim ulang pengajuan
          </button>
        </div>
      </div>
    </form>

    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">SEBELUM KIRIM ULANG</p>
      <h3 class="mt-1.5 text-base font-bold text-[#18181b]">Periksa perbaikan</h3>
      <p class="mt-1 text-xs text-[#71717a]">Pastikan nama program beasiswa dan batas pengumpulan sudah dicantumkan.</p>

      <div class="mt-4 space-y-3 border-t border-[#f1f5f9] pt-4 text-xs">
        <div>
          <div class="font-semibold text-[#18181b]">Nomor tetap sama</div>
          <p class="mt-0.5 text-[#71717a]">Perbaikan dikirim dengan nomor {{ $letter->number ?? 'AKD-2026-048' }}. Anda tidak perlu membuat pengajuan baru.</p>
        </div>
      </div>
    </aside>
  </div>
@endsection