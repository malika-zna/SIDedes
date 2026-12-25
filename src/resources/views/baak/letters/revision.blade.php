@extends('layouts.sidedes', ['title' => 'Minta Revisi · SIDedes', 'breadcrumb' => 'Antrean verifikasi'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $id = $letter->id ?? '01941234-5678-7000-8000-000000000001';
    $cancelUrl = $isPreview ? url("/preview/letters/{$id}/verify?role=BAAK") : route('baak.letters.verify', $id);
    $formAction = $isPreview ? url('/preview/letters?role=BAAK&status=Perlu+revisi') : route('baak.letters.request-revision', $id);
  @endphp

  <div>
    <p class="text-[11px] font-bold tracking-wider uppercase" style="color: #6b21a8;">SIDEDES / BAAK / DETAIL VERIFIKASI
    </p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-zinc-900">Minta revisi</h1>
    <p class="mt-1 text-sm text-zinc-500">Jelaskan apa yang perlu dilengkapi mahasiswa sebelum pengajuan dapat diperiksa
      kembali.</p>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <form method="{{ $isPreview ? 'GET' : 'POST' }}" action="{{ $formAction }}"
      class="overflow-hidden rounded-xl border border-slate-200 bg-white">
      @if(!$isPreview) @csrf @endif

      <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 text-white"
        style="background: linear-gradient(90deg, #2c1a47 0%, #412866 100%);">
        <div class="flex items-center gap-3.5">
          <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white/15">
            @include('partials.icon', ['name' => 'file', 'size' => 19])
          </span>
          <div>
            <h2 class="text-lg font-bold">{{ $letter->title ?? 'Surat Aktif Kuliah' }}</h2>
            <p class="text-xs text-purple-200">{{ $letter->number ?? 'AKD-2026-048' }} ·
              {{ $letter->applicant_name ?? 'Nadia Putri' }}</p>
          </div>
        </div>
        <span class="rounded-full px-3 py-1 text-xs font-semibold"
          style="background-color: #fef3c7; color: #92400e;">Menunggu</span>
      </div>

      <div class="p-6">
        <h3 class="text-base font-bold text-zinc-900">Catatan BAAK</h3>
        <p class="mt-0.5 text-xs text-zinc-500">Catatan ini akan tampil pada detail pengajuan dan formulir perbaikan
          mahasiswa.</p>

        <div class="mt-4">
          <label class="block text-xs font-semibold text-zinc-900">Bagian yang perlu diperbaiki</label>
          <input type="text" name="revision_field" value="Keterangan tambahan" readonly
            class="mt-1.5 min-h-10 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm text-zinc-600" />
        </div>

        <div class="mt-4">
          <label class="block text-xs font-semibold text-zinc-900">Catatan untuk mahasiswa *</label>
          <textarea name="note" rows="4" required
            class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white p-3 text-sm text-zinc-900">Tambahkan nama program beasiswa dan batas pengumpulan pada kolom Keterangan tambahan, lalu kirim ulang pengajuan.</textarea>
        </div>

        <div class="mt-4 rounded-xl border border-indigo-200 p-3.5 text-xs"
          style="background-color: #eef2ff; color: #3730a3;">
          <div class="font-bold">Status berubah menjadi Perlu revisi</div>
          <p class="mt-0.5">Pengajuan kembali ke antrean verifikasi setelah mahasiswa mengirim perbaikan.</p>
        </div>

        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5">
          <a href="{{ $cancelUrl }}"
            class="inline-flex min-h-10 items-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-zinc-900 hover:bg-slate-50">
            Batal
          </a>
          <button type="submit" style="background-color: #d9f972;"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg px-4 text-xs font-semibold text-zinc-900">
            Kirim permintaan revisi
          </button>
        </div>
      </div>
    </form>

    <aside class="rounded-xl border border-slate-200 bg-white p-5">
      <p class="text-[10px] font-bold tracking-wider text-zinc-500 uppercase">INFORMASI PENGAJUAN</p>
      <h3 class="mt-1.5 text-base font-bold text-zinc-900">Rincian pengajuan</h3>
      <dl class="mt-4 space-y-3 text-xs">
        <div>
          <dt class="text-zinc-500">Nomor pengajuan</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->number ?? 'AKD-2026-048' }}</dd>
        </div>
        <div>
          <dt class="text-zinc-500">Pemohon</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->applicant_name ?? 'Nadia Putri' }} · 23104027</dd>
        </div>
        <div>
          <dt class="text-zinc-500">Keperluan</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->purpose ?? 'Beasiswa' }}</dd>
        </div>
        <div>
          <dt class="text-zinc-500">Ditujukan kepada</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->recipient ?? 'Panitia Seleksi Beasiswa' }}</dd>
        </div>
      </dl>

      <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs">
        <div class="font-semibold text-zinc-900">Isian saat ini</div>
        <p class="mt-0.5 text-zinc-500">{{ $letter->detail ?? 'Persyaratan administrasi pendaftaran beasiswa.' }}</p>
      </div>
    </aside>
  </div>
@endsection

D. Halaman 4, 5, & 6: Pratinjau Templat, Konfirmasi Penerbitan, & Bukti Terbit

1. resources/views/baak/letters/template-preview.blade.php (Gambar 4):
blade
@extends('layouts.sidedes', ['title' => 'Pratinjau Surat dari Templat · SIDedes', 'breadcrumb' => 'Antrean verifikasi'])

@section('content')
  @php
    $isPreview = isset($previewUser);
    $id = $letter->id ?? '01941234-5678-7000-8000-000000000001';
    $backUrl = $isPreview ? url("/preview/letters/{$id}/verify?role=BAAK") : route('baak.letters.verify', $id);
    $confirmUrl = $isPreview ? url("/preview/letters/{$id}/publish-confirm?role=BAAK") : route('baak.letters.publish-confirm', $id);
  @endphp

  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <p class="text-[11px] font-bold tracking-wider uppercase" style="color: #6b21a8;">SIDEDES / BAAK / TEMPLAT SURAT</p>
      <h1 class="mt-1 text-3xl font-bold tracking-tight text-zinc-900">Pratinjau surat dari templat</h1>
      <p class="mt-1 text-sm text-zinc-500">Tinjau hasil pengisian templat sebelum menerbitkan surat akademik.</p>
    </div>

    <div class="flex items-center gap-2.5">
      <a href="{{ $backUrl }}"
        class="inline-flex min-h-10 items-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-zinc-900 hover:bg-slate-50">
        Kembali ke detail
      </a>
      <a href="{{ $confirmUrl }}" style="background-color: #d9f972;"
        class="inline-flex min-h-10 items-center rounded-lg px-4 text-xs font-semibold text-zinc-900">
        › Lanjut ke penerbitan
      </a>
    </div>
  </div>

  <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
      <div class="flex items-center justify-between border-b border-slate-200 bg-white px-5 py-3 text-xs">
        <span class="font-semibold text-zinc-900">Surat Aktif Kuliah.pdf</span>
        <span class="rounded bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-zinc-600">Draf · 1 halaman</span>
      </div>

      <div class="p-6 sm:p-8">
        <div class="mx-auto max-w-xl rounded-xl border border-slate-200 bg-white p-8 shadow-sm sm:p-10">
          <div class="border-b border-slate-100 pb-4">
            <p class="text-[10px] font-bold tracking-wider uppercase" style="color: #6b21a8;">DOKUMEN CONTOH / TIDAK
              BERLAKU</p>
            <h2 class="mt-1 text-lg font-bold text-zinc-900">STIKes Kendedes Malang</h2>
            <p class="text-xs text-zinc-500">Bagian Administrasi Akademik dan Kemahasiswaan</p>
          </div>

          <div class="mt-5">
            <h3 class="text-sm font-bold text-zinc-900 uppercase">SURAT KETERANGAN AKTIF KULIAH</h3>
            <p class="text-xs text-zinc-500">Referensi pengajuan: {{ $letter->number ?? 'AKD-2026-048' }}</p>

            <p class="mt-4 text-xs leading-relaxed text-zinc-700">
              Bagian Administrasi Akademik dan Kemahasiswaan STIKes Kendedes Malang menerangkan bahwa:
            </p>

            <table class="mt-3 w-full text-xs">
              <tr>
                <td class="w-32 py-1 text-zinc-500">Nama</td>
                <td class="py-1 font-semibold text-zinc-900">{{ $letter->applicant_name ?? 'Nadia Putri' }}</td>
              </tr>
              <tr>
                <td class="py-1 text-zinc-500">NIM</td>
                <td class="py-1 font-semibold text-zinc-900">23104027</td>
              </tr>
              <tr>
                <td class="py-1 text-zinc-500">Program studi</td>
                <td class="py-1 font-semibold text-zinc-900">S1 Keperawatan</td>
              </tr>
              <tr>
                <td class="py-1 text-zinc-500">Semester</td>
                <td class="py-1 font-semibold text-zinc-900">7</td>
              </tr>
            </table>

            <p class="mt-4 text-xs leading-relaxed text-zinc-700">
              Mahasiswa tersebut tercatat aktif pada semester berjalan. Surat ini dibuat untuk melengkapi persyaratan
              administrasi pendaftaran beasiswa.
            </p>
            <p class="mt-3 text-xs leading-relaxed text-zinc-700">
              Demikian surat keterangan ini dibuat untuk digunakan sebagaimana mestinya.
            </p>

            <div class="mt-8">
              <div class="text-xs font-semibold text-zinc-900">Malang, 23 Desember 2026</div>
              <div class="text-xs text-zinc-500">Bagian Administrasi Akademik dan Kemahasiswaan</div>
            </div>

            <div class="mt-8 border-t border-dashed border-slate-200 pt-3 text-[11px] text-zinc-400">
              Contoh untuk pratinjau SIDedes. Bukan surat resmi.
            </div>
          </div>
        </div>
      </div>
    </section>

    <aside class="rounded-xl border border-slate-200 bg-white p-5">
      <p class="text-[10px] font-bold tracking-wider text-zinc-500 uppercase">TEMPLAT SURAT</p>
      <h3 class="mt-1.5 text-base font-bold text-zinc-900">{{ $letter->title ?? 'Surat Aktif Kuliah' }}</h3>
      <span class="mt-2 inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold"
        style="background-color: #f3e8ff; color: #6b21a8;">Diverifikasi</span>

      <dl class="mt-4 space-y-3 text-xs">
        <div>
          <dt class="text-zinc-500">No. pengajuan</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->number ?? 'AKD-2026-048' }}</dd>
        </div>
        <div>
          <dt class="text-zinc-500">Pemohon</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">{{ $letter->applicant_name ?? 'Nadia Putri' }} · 23104027</dd>
        </div>
        <div>
          <dt class="text-zinc-500">Data templat</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">Profil akademik dan pengajuan mahasiswa</dd>
        </div>
        <div>
          <dt class="text-zinc-500">Pemeriksaan terakhir</dt>
          <dd class="mt-0.5 font-semibold text-zinc-900">23 Desember 2026, 11.18 WIB</dd>
        </div>
      </dl>

      <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs">
        <div class="font-semibold text-zinc-900">Dokumen contoh</div>
        <p class="mt-0.5 text-zinc-500">Draf menggunakan data contoh dan bukan surat resmi.</p>
      </div>
    </aside>
  </div>
@endsection