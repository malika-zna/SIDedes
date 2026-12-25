@extends('layouts.sidedes', ['title' => 'Pratinjau Surat · SIDedes', 'breadcrumb' => 'Pengajuan saya'])

@section('content')
  @php $user = auth()->user() ?? ($previewUser ?? null); @endphp

  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">PENGAJUAN SAYA / PRATINJAU PDF</p>
      <h1 class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Pratinjau {{ $letter->title ?? 'Surat Aktif Kuliah' }}</h1>
      <p class="mt-1 text-sm text-[#71717a]">Lihat contoh surat untuk pengajuan {{ $letter->number ?? 'AKD-2026-048' }} sebelum mengunduh.</p>
    </div>

    <div class="flex items-center gap-2.5">
      <a href="{{ route('letters.show', $letter->id ?? 1) }}"
        class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
        ← Kembali ke status
      </a>
      <a href="{{ route('letters.download', $letter->id ?? 1) }}"
        class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
        Unduh PDF
      </a>
    </div>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <!-- Viewer Kertas Dokumen -->
    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-[#f8fafc]">
      <div class="flex items-center justify-between border-b border-[#e5e7eb] bg-white px-5 py-3 text-xs">
        <span class="flex items-center gap-2 font-semibold text-[#18181b]">
          @include('partials.icon', ['name' => 'file', 'size' => 15]) Surat Aktif Kuliah.pdf
        </span>
        <span class="rounded bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-[#52525b]">Halaman 1 dari 1</span>
      </div>

      <div class="p-5 sm:p-8">
        <div class="mx-auto max-w-xl rounded-xl border border-[#e5e7eb] bg-white p-8 shadow-sm sm:p-10">
          <div class="border-b border-[#f1f5f9] pb-4">
            <p class="text-[10px] font-bold tracking-[.14em] text-[#6b21a8] uppercase">DOKUMEN CONTOH / TIDAK BERLAKU</p>
            <h2 class="mt-1 text-lg font-bold text-[#18181b]">STIKes Kendedes Malang</h2>
            <p class="text-xs text-[#71717a]">Bagian Administrasi Akademik dan Kemahasiswaan</p>
          </div>

          <div class="mt-5">
            <h3 class="text-sm font-bold tracking-wide text-[#18181b] uppercase">SURAT KETERANGAN AKTIF KULIAH</h3>
            <p class="text-xs text-[#71717a]">Referensi pengajuan: {{ $letter->number ?? 'AKD-2026-048' }}</p>

            <p class="mt-4 text-xs leading-relaxed text-[#3f3f46]">
              Bagian Administrasi Akademik dan Kemahasiswaan STIKes Kendedes Malang menerangkan bahwa:
            </p>

            <table class="mt-3 w-full text-xs">
              <tr>
                <td class="w-32 py-1 text-[#71717a]">Nama</td>
                <td class="py-1 font-semibold text-[#18181b]">{{ $user?->name ?? 'Nadia Putri' }}</td>
              </tr>
              <tr>
                <td class="py-1 text-[#71717a]">NIM</td>
                <td class="py-1 font-semibold text-[#18181b]">{{ $user?->nim ?? '23104027' }}</td>
              </tr>
              <tr>
                <td class="py-1 text-[#71717a]">Program studi</td>
                <td class="py-1 font-semibold text-[#18181b]">{{ $user?->prodi ?? 'S1 Keperawatan' }}</td>
              </tr>
              <tr>
                <td class="py-1 text-[#71717a]">Semester</td>
                <td class="py-1 font-semibold text-[#18181b]">{{ $user?->semester ?? '7' }}</td>
              </tr>
            </table>

            <p class="mt-4 text-xs leading-relaxed text-[#3f3f46]">
              Mahasiswa tersebut tercatat aktif pada semester berjalan. Surat ini dibuat untuk melengkapi persyaratan administrasi {{ strtolower($letter->purpose ?? 'pendaftaran beasiswa') }}.
            </p>

            <p class="mt-3 text-xs leading-relaxed text-[#3f3f46]">
              Demikian surat keterangan ini dibuat untuk digunakan sebagaimana mestinya.
            </p>

            <div class="mt-8">
              <div class="text-xs font-semibold text-[#18181b]">Malang, 23 Desember 2026</div>
              <div class="text-xs text-[#71717a]">Bagian Administrasi Akademik dan Kemahasiswaan</div>
            </div>

            <div class="mt-8 border-t border-dashed border-[#e5e7eb] pt-3 text-[11px] text-[#71717a]">
              Contoh untuk pratinjau SIDedes. Bukan surat resmi.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Panel Samping Rincian Surat -->
    <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
      <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">INFORMASI DOKUMEN</p>
      <h3 class="mt-1.5 text-base font-bold text-[#18181b]">Rincian surat</h3>

      <span class="mt-3 inline-flex items-center gap-1 rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-xs font-semibold text-[#166534]">
        ✓ Terbit
      </span>

      <dl class="mt-4 space-y-3 text-xs">
        <div>
          <dt class="text-[#71717a]">Pemohon</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $user?->name ?? 'Nadia Putri' }} · {{ $user?->nim ?? '23104027' }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Keperluan</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $letter->purpose ?? 'Beasiswa' }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Ditujukan kepada</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">{{ $letter->recipient ?? 'Panitia Seleksi Beasiswa' }}</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Unit pemroses</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">BAAK</dd>
        </div>
        <div>
          <dt class="text-[#71717a]">Tanggal terbit</dt>
          <dd class="mt-0.5 font-semibold text-[#18181b]">23 Desember 2026</dd>
        </div>
      </dl>

      <div class="mt-4 rounded-lg border border-[#f1f5f9] bg-[#f8fafc] p-3 text-xs">
        <div class="font-semibold text-[#18181b]">Dokumen contoh</div>
        <p class="mt-0.5 text-[#71717a]">Pratinjau ini tidak berlaku sebagai surat resmi.</p>
      </div>
    </aside>
  </div>
@endsection