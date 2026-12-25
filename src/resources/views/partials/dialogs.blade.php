@php
  $dialogUser = auth()->user() ?? ($previewUser ?? null);
  $dialogRole = $dialogUser?->role;
  $dialogTypes = $types ?? [
    'AK' => ['Surat Aktif Kuliah', 'Instansi tujuan', 'MAHASISWA'],
    'PP' => ['Surat Pengantar Penelitian', 'Judul dan lokasi penelitian', 'MAHASISWA'],
    'IP' => ['Surat Izin Praktik', 'Lokasi dan periode praktik', 'MAHASISWA'],
    'SK' => ['Surat Keputusan', 'Pokok keputusan', 'HRD'],
    'ST' => ['Surat Tugas', 'Tugas, lokasi, dan periode', 'HRD'],
    'SKK' => ['Surat Keterangan Kerja', 'Jabatan dan unit kerja', 'HRD'],
  ];
  $dialogStats = $stats ?? ['total' => 0, 'pending' => 0, 'processing' => 0, 'issued' => 0];
@endphp

<dialog id="sidedes-dialog" aria-labelledby="sidedes-dialog-title"
  class="m-auto max-h-[90dvh] w-[min(92vw,510px)] rounded-2xl border border-slate-200 bg-white p-6 text-[#162a43] shadow-xl">
  <div class="mb-4 flex items-center justify-between gap-3">
    <h2 id="sidedes-dialog-title" class="text-xl font-bold"></h2>
    <button type="button" data-close-dialog onclick="this.closest('dialog').close()"
      class="grid size-11 shrink-0 place-items-center rounded-lg hover:bg-slate-100" aria-label="Tutup">
      @include('partials.icon', ['name' => 'close'])
    </button>
  </div>

  <div data-panel="create" class="hidden">
    <form method="POST"
      action="{{ \Illuminate\Support\Facades\Route::has('letters.store') ? route('letters.store') : '#' }}"
      class="space-y-4">
      @csrf
      <label class="block text-sm font-semibold">Jenis surat
        <select name="category"
          class="mt-2 min-h-11 w-full rounded-lg border border-[#dce3eb] bg-white px-3 py-2 text-sm text-[#162a43]">
          @foreach($dialogTypes as $code => $meta)
            @if(!$dialogRole || ($meta[2] ?? 'MAHASISWA') === $dialogRole)
              <option value="{{ $code }}">{{ $meta[0] }}</option>
            @endif
          @endforeach
        </select>
      </label>
      @if($dialogRole === 'HRD')
        <label class="block text-sm font-semibold">Nama pegawai
          <input required maxlength="180" name="subject"
            class="mt-2 min-h-11 w-full rounded-lg border border-[#dce3eb] bg-white px-3 py-2 text-sm text-[#162a43]" />
        </label>
      @endif
      <label class="block text-sm font-semibold">Keperluan
        <input required maxlength="240" name="purpose"
          class="mt-2 min-h-11 w-full rounded-lg border border-[#dce3eb] bg-white px-3 py-2 text-sm text-[#162a43]" />
      </label>
      <label class="block text-sm font-semibold">Keterangan / Detail
        <textarea required maxlength="2000" name="detail" rows="3"
          class="mt-2 min-h-11 w-full rounded-lg border border-[#dce3eb] bg-white px-3 py-2 text-sm text-[#162a43]"></textarea>
      </label>
      <div class="flex flex-wrap justify-end gap-2">
        <button type="submit" name="status" value="Draft"
          class="inline-flex min-h-11 items-center justify-center rounded-lg border border-[#dce3eb] bg-white px-4 text-sm font-semibold text-[#233954] hover:bg-slate-50">Simpan
          Draf</button>
        <button type="submit" name="status" value="Menunggu Verifikasi"
          class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#edbc65] px-4 text-sm font-semibold text-[#17273a] hover:bg-[#f5cd86]">Ajukan
          Surat</button>
      </div>
    </form>
  </div>

  <div data-panel="validate" class="hidden">
    <form method="GET"
      action="{{ \Illuminate\Support\Facades\Route::has('letters.validate.form') ? route('letters.validate.form') : '/validate' }}"
      class="space-y-4">
      <label class="block text-sm font-semibold">Token validasi
        <input name="token" required maxlength="100" placeholder="Masukkan kode pada surat"
          class="mt-2 min-h-11 w-full rounded-lg border border-[#dce3eb] bg-white px-3 py-2 text-sm text-[#162a43]" />
      </label>
      <button type="submit"
        class="inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-[#edbc65] px-4 text-sm font-semibold text-[#17273a] hover:bg-[#f5cd86]">Periksa
        Keaslian</button>
    </form>
  </div>

  <div data-panel="detail" class="hidden">
    <div class="space-y-3 text-sm">
      <p class="font-bold" data-detail-category></p>
      <p>Status: <span class="font-semibold" data-detail-status></span></p>
      <p class="break-words">Keperluan: <span data-detail-purpose></span></p>
      <p class="break-words">Catatan: <span data-detail-note></span></p>
    </div>
  </div>

  <div data-panel="help" class="hidden">
    <div class="space-y-3 text-sm leading-6 text-[#465d77]">
      <p><strong>Pengajuan:</strong> pilih jenis surat, isi data yang diminta, lalu simpan draf atau ajukan.</p>
      <p><strong>Status:</strong> gunakan riwayat untuk melihat perkembangan. Surat yang telah terbit bisa diunduh dari
        detail pengajuan.</p>
      <p><strong>Validasi:</strong> buka tautan QR pada PDF atau masukkan token melalui menu Validasi Surat.</p>
    </div>
  </div>

  <div data-panel="profile" class="hidden">
    <div class="space-y-2 text-sm">
      <p class="font-bold">{{ $dialogUser?->name ?? 'Tamu' }}</p>
      @if($dialogRole)
      <p>Peran: {{ $dialogRole }}</p>@endif
      @if(!empty($dialogUser?->nim))
      <p>NIM: {{ $dialogUser->nim }}</p>@endif
      @if(!empty($dialogUser?->prodi))
      <p>Program studi: {{ $dialogUser->prodi }}</p>@endif
    </div>
  </div>

  <div data-panel="notifications" class="hidden">
    <div class="space-y-3 text-sm">
      <p>{{ $dialogStats['pending'] ?? 0 }} menunggu verifikasi, {{ $dialogStats['processing'] ?? 0 }} sedang diproses,
        dan {{ $dialogStats['issued'] ?? 0 }} telah terbit.</p>
      @if(\Illuminate\Support\Facades\Route::has('letters.index'))
        <a href="{{ route('letters.index') }}"
          class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-[#dce3eb] bg-white px-4 text-sm font-semibold text-[#233954] hover:bg-slate-50">
          Buka Riwayat Surat @include('partials.icon', ['name' => 'arrow', 'size' => 16])
        </a>
      @endif
    </div>
  </div>
</dialog>