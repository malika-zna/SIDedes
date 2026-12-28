{{-- Tambah dan ubah template untuk BAAK dan HRD. Butuh: $template (null untuk template baru), $book --}}
@php
  use App\Support\BaakUi;
  use App\Support\LetterTemplate;
  use App\Support\Officials;

  $isPreview = BaakUi::isPreview();
  $new = $template === null;
  $hrd = $book === 'HRD';
  $c = $template->content ?? [
    'basis' => [], 'middle' => '', 'signer_rows' => 0, 'body' => $hrd ? "Perihal: {keperluan}.\n{keterangan}" : '', 'copies' => ['Arsip'], 'family' => [],
    'opening' => $hrd ? 'Ketua {kampus} menerangkan bahwa:' : 'Wakil Ketua III Bidang Kemahasiswaan {kampus_lengkap} dengan ini menerangkan bahwa:',
    'fields' => $hrd ? ['nama' => '', 'id_pegawai' => '', 'unit_kerja' => '', 'jabatan' => ''] : ['nama' => '', 'nim' => '', 'prodi' => ''],
    'closing' => 'Demikian surat ini dibuat untuk dipergunakan sebagaimana mestinya.',
  ];
  $checked = $errors->any() ? (array) old('fields', []) : array_keys($c['fields']);
  $request = $template?->layout === 'permohonan';
  $action = $isPreview ? '#' : ($new ? route('templates.store') : route('templates.update', $template->code));
  $signers = array_map(fn($label) => $label[1], $hrd ? ['KETUA' => Officials::LABELS['KETUA']] : Officials::LABELS);
  $layout = old('layout', $template->layout ?? 'keterangan');
@endphp

<x-baak.heading :title="$new ? 'Tambah template' : 'Ubah template'"
  :description="$new ? 'Buat jenis surat baru yang bisa dipilih ' . ($hrd ? 'saat mencatat permohonan' : 'mahasiswa saat mengajukan surat') : 'Perubahan berlaku untuk surat berikutnya. Surat yang sudah terbit tidak ikut berubah.'" />

<div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
  <x-baak.card class="px-[19px] py-[17px]">
    <form id="template-form" method="POST" action="{{ $action }}" @if($isPreview) data-preview-form @endif class="flex flex-col gap-4">
      @csrf
      @unless($new)@method('PUT')@endunless

      <x-baak.section-title title="Identitas surat" description="Kolom bertanda * wajib diisi" />
      <div class="grid gap-x-3.5 gap-y-[13px] sm:grid-cols-2">
        <x-baak.input label="Nama template" name="name" :value="$template->name ?? ''" placeholder="Contoh: Surat Izin Cuti" maxlength="120" />
        <x-baak.input label="Judul di kepala surat" name="heading" :value="$template->heading ?? ''" placeholder="Contoh: Surat Izin Cuti" maxlength="150" />
        @if($new)
          <x-baak.input label="Kode nomor" name="number_code" placeholder="{{ $hrd ? 'Contoh: 2/SIC' : 'Contoh: 2.3/SRK' }}" maxlength="20" hint="Angka, garis miring, lalu huruf besar" />
          <x-baak.input label="Bentuk surat" name="layout" :value="$layout" :options="['keterangan' => 'Surat keterangan', 'permohonan' => 'Surat permohonan (ada penerima)']" data-layout />
          <x-baak.input label="Penanda tangan" name="signer" :value="$hrd ? 'KETUA' : 'WAKET_3'" :options="$signers" />
          <x-baak.input label="Tanda tangan yang boleh dipilih" name="signature" value="Keduanya" :options="LetterTemplate::SIGNATURES" />
        @else
          <x-baak.input label="Kode nomor" name="number_code_locked" :value="$template->number_code" locked />
          <x-baak.input label="Penanda tangan" name="signer_locked" :value="LetterTemplate::signerRole($template->code)" locked />
        @endif
        <x-baak.input label="Status" name="status" :value="$template->status ?? 'Draf'" :options="['Aktif', 'Draf']" hint="Draf belum muncul di formulir pengajuan" />
      </div>
      @unless($new)<p class="-mt-1 text-[12px]/[17px] text-baak-muted">Kode nomor dan penanda tangan diatur Admin di Konfigurasi surat.</p>@endunless
      <div class="h-px bg-baak-line"></div>

      <x-baak.section-title title="Data yang ditampilkan" description="Centang data yang muncul sebagai baris di surat" />
      <fieldset class="flex flex-wrap gap-2">
        <legend class="sr-only">Data yang ditampilkan</legend>
        @foreach(LetterTemplate::rowTokens($book) as $token => $label)
          <label class="cursor-pointer rounded-[17.5px] border border-baak-border bg-white px-[14px] py-2 text-[12px]/[17px] font-semibold text-baak-muted transition hover:bg-baak-box has-checked:border-baak-green has-checked:bg-baak-soft has-checked:text-baak-green has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-baak-green">
            <input type="checkbox" name="fields[]" value="{{ $token }}" @checked(in_array($token, $checked, true)) class="sr-only" />{{ $label }}
          </label>
        @endforeach
      </fieldset>
      @error('fields')<p class="text-[12px]/[17px] font-medium text-[#9a3b2e]">{{ $message }}</p>@enderror
      <div class="h-px bg-baak-line"></div>

      <x-baak.section-title title="Kalimat surat" description="Klik isian di panel kanan untuk menyisipkannya. Tekan Enter untuk paragraf baru." />
      <div class="grid gap-y-[13px]">
        @if($new || $request)
          <div data-request-only @if($layout !== 'permohonan') hidden @endif>
            <x-baak.input label="Dasar surat (Menunjuk)" name="basis" :required="false" rows="3" :value="implode(PHP_EOL, $c['basis'])" maxlength="2000" hint="Satu baris untuk satu dasar surat" data-text />
          </div>
        @endif
        <x-baak.input label="Kalimat pembuka" name="opening" rows="2" :value="$c['opening']" maxlength="2000" data-text />
        @if($c['signer_rows'])
          <x-baak.input label="Kalimat setelah data penanda tangan" name="middle" :required="false" rows="1" :value="$c['middle']" maxlength="1000" data-text />
        @endif
        <x-baak.input label="Isi surat" name="body" :required="false" rows="4" :value="$c['body']" maxlength="4000" :hint="$c['family'] ? 'Data orang tua tampil otomatis setelah bagian ini' : null" data-text />
        <x-baak.input label="Kalimat penutup" name="closing" rows="2" :value="$c['closing']" maxlength="1000" data-text />
        <x-baak.input label="Tembusan" name="copies" :required="false" rows="3" :value="implode(PHP_EOL, $c['copies'])" maxlength="1000" hint="Satu baris untuk satu penerima tembusan" data-text />
      </div>
      <div class="h-px bg-baak-line"></div>
      <div class="flex flex-wrap items-center justify-between gap-2">
        <x-baak.button :href="BaakUi::url('/templates', $new ? [] : ['pilih' => $template->code, 'status' => $template->status === 'Draf' ? 'Draf' : null])">Batal</x-baak.button>
        <x-baak.button type="submit" variant="primary" icon="edit-white-16">{{ $new ? 'Simpan template' : 'Simpan perubahan' }}</x-baak.button>
      </div>
    </form>
  </x-baak.card>

  <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px] xl:sticky xl:top-4">
    <p class="text-[12px]/[16px] font-semibold text-baak-green">Isian otomatis</p>
    <h2 class="text-[17px]/[24px] font-bold">Sisipkan ke kalimat</h2>
    <p class="text-[13px]/[18px] text-baak-muted">Letakkan kursor di kolom kalimat, lalu klik isian di bawah. Isinya diganti data asli saat surat dibuat.</p>
    <div class="flex flex-wrap gap-1.5">
      @foreach(LetterTemplate::tokens($book) as $token => $label)
        <button type="button" data-token="{{ '{' . $token . '}' }}" class="cursor-pointer rounded-xl bg-baak-soft px-2 py-1 text-[11px]/[16px] font-bold text-baak-green transition hover:bg-[#cbebdd]">{{ $label }}</button>
      @endforeach
    </div>
    <div class="h-px bg-baak-line"></div>
    <x-baak.tip icon="info-green-16" title="Contoh">Tulisan {{ '{nama}' }} akan menjadi {{ $hrd ? 'nama pegawai' : 'nama mahasiswa' }} di surat</x-baak.tip>
  </x-baak.card>
</div>

@push('scripts')
  <script>
    (function () {
      const texts = [...document.querySelectorAll('#template-form textarea')];
      let target = document.querySelector('#template-form textarea[name="body"]');
      texts.forEach((text) => {
        text.setSelectionRange(text.value.length, text.value.length);
        text.addEventListener('focus', () => { target = text; });
      });
      document.querySelectorAll('[data-token]').forEach((button) => button.addEventListener('click', () => {
        target.setRangeText(button.dataset.token, target.selectionStart, target.selectionEnd, 'end');
        target.focus();
      }));
      document.querySelector('select[data-layout]')?.addEventListener('change', (event) => {
        document.querySelector('[data-request-only]').hidden = event.target.value !== 'permohonan';
      });
    })();
  </script>
@endpush
