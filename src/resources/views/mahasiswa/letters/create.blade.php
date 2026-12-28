@extends('layouts.mahasiswa', ['breadcrumb' => 'Ajukan surat', 'active' => 'create'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\LetterForm;
    use App\Support\MahasiswaUi;

    $isPreview = BaakUi::isPreview();
    $types = LetterForm::TYPES;
    $auto = LetterForm::auto(auth()->user() ?? $previewUser, $waket3 ?? null, $kaprodi ?? null, $activeAcademicYear ?? null);

    // $source terisi saat mahasiswa memilih "Ajukan lagi dengan data ini" dari Arsip surat.
    $source = $source ?? null;
    $selected = old('category', $source->category ?? 'SKA');
    $selected = is_string($selected) && isset($types[$selected]) ? $selected : 'SKA';
    $startAtForm = $errors->any() || old('category') !== null || $source;
    $yearId = data_get($activeAcademicYear ?? null, 'id');
  @endphp

  {{-- Langkah 1: pilih jenis surat --}}
  <div id="step-1" class="flex animate-rise flex-col gap-4.5" @if($startAtForm) hidden @endif>
    <x-baak.heading title="Ajukan surat" description="Pilih jenis surat akademik yang sesuai dengan kebutuhan Anda" />
    <x-mahasiswa.stepper :current="1" interactive />

    <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
      <x-baak.card class="flex flex-col gap-3.5 px-5 py-5">
        <div>
          <h2 class="text-title font-bold">Jenis surat akademik</h2>
          <p class="mt-1 text-body text-baak-muted">Pilih satu jenis surat untuk melanjutkan</p>
        </div>
        <div role="radiogroup" aria-label="Jenis surat akademik" class="flex flex-col gap-3.5">
          @foreach($types as $code => $type)
            <label class="group relative flex cursor-pointer items-center gap-3 rounded-card border border-baak-border bg-white px-3 py-3 transition hover:bg-baak-row has-checked:border-baak-green has-checked:bg-baak-soft has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-baak-green">
              <input type="radio" name="selected_type" value="{{ $code }}" autocomplete="off" @checked($code === $selected) class="absolute size-px opacity-0" />
              <span class="shrink-0 rounded-control bg-baak-tile p-2.5 group-has-checked:bg-white"><x-baak.icon :name="$type['icon']" /></span>
              <span class="min-w-0 flex-1">
                <span class="block text-body font-semibold">{{ $type['name'] }}</span>
                <span class="mt-0.5 block text-note text-baak-muted">{{ $type['short'] }}</span>
              </span>
              <x-baak.icon name="radio-off-22" class="group-has-checked:hidden" />
              <x-baak.icon name="radio-on-22" class="hidden group-has-checked:block" />
            </label>
          @endforeach
        </div>
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button large :href="MahasiswaUi::url('/')" icon="back-green-16">Kembali ke dasbor</x-baak.button>
          <x-baak.button large data-go-step="2" variant="primary" icon-end="arrow-white-16">Lanjut ke formulir</x-baak.button>
        </div>
      </x-baak.card>

      @foreach($types as $code => $type)
        <div data-type="{{ $code }}" @if($code !== $selected) hidden @endif>
          <x-mahasiswa.side eyebrow="Jenis surat terpilih" :title="$type['name']">
            <p class="text-body text-baak-muted">{{ $type['desc'] }}</p>
            <div class="h-px bg-baak-line"></div>
            <x-mahasiswa.tip icon="brief-green-16" title="Contoh keperluan">{{ $type['example'] }}</x-mahasiswa.tip>
            <x-mahasiswa.tip icon="shield-green-16" title="Peninjauan oleh BAAK">{{ $type['unit'] }}</x-mahasiswa.tip>
          </x-mahasiswa.side>
        </div>
      @endforeach
    </div>
  </div>

  {{-- Langkah 2: isi formulir --}}
  <div id="step-2" class="flex animate-rise flex-col gap-4.5" @if(!$startAtForm) hidden @endif>
    @foreach($types as $code => $type)
      <div data-type="{{ $code }}" @if($code !== $selected) hidden @endif>
        <x-baak.heading :title="'Formulir ' . $type['name']" description="Periksa data akademik dan isi keperluan surat sebelum mengirim pengajuan" />
      </div>
    @endforeach
    <x-mahasiswa.stepper :current="2" interactive />

    <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
      <x-baak.card class="px-5 py-5">
        {{-- Pada pratinjau, isian tidak diberi name agar tidak ikut terkirim. --}}
        <form method="{{ $isPreview ? 'GET' : 'POST' }}" action="{{ $isPreview ? url('/preview/letters/new/confirmation') : route('letters.store') }}"
          class="flex flex-col gap-3.5">
          @if($isPreview)
            <input type="hidden" name="role" value="MAHASISWA">
          @else
            @csrf
            @if($yearId)<input type="hidden" name="academic_year_id" value="{{ $yearId }}">@endif
          @endif
          <input type="hidden" name="category" id="form-category" value="{{ $selected }}">

          @foreach($types as $code => $type)
            @php
              $saved = ($source->category ?? null) === $code ? $source->details_data + ['purpose_category' => $source->purpose] : [];
            @endphp
            <div data-type="{{ $code }}" data-fields class="flex flex-col gap-3.5" @if($code !== $selected) hidden @endif>
              @include('mahasiswa.letters.partials.fields', ['sections' => LetterForm::sections($code, $auto, $saved), 'prefix' => $code, 'named' => !$isPreview])
            </div>
          @endforeach

          @include('mahasiswa.letters.partials.closing', ['notes' => old('notes', $source ? LetterForm::notes($source) : ''), 'named' => !$isPreview])
          <div class="flex flex-wrap items-center justify-between gap-2">
            <x-baak.button large data-go-step="1" icon="back-green-16">Kembali</x-baak.button>
            <x-baak.button large type="submit" variant="primary" icon="send-form-16">Kirim pengajuan</x-baak.button>
          </div>
        </form>
      </x-baak.card>

      <x-mahasiswa.side eyebrow="Sebelum mengirim" title="Periksa kembali data">
        <p class="text-body text-baak-muted">Data mahasiswa, pejabat, dan tahun akademik terisi otomatis. Isian Anda tetap tersimpan saat berpindah langkah</p>
        <div class="h-px bg-baak-line"></div>
        <x-mahasiswa.tip icon="info-green-16" title="Data akademik tidak sesuai?">Hubungi BAAK sebelum meneruskan pengajuan</x-mahasiswa.tip>
        <x-mahasiswa.tip icon="edit-soft-16" title="Lengkapi kolom bertanda *">Isian yang lengkap membantu BAAK menyiapkan surat lebih cepat</x-mahasiswa.tip>
      </x-mahasiswa.side>
    </div>
  </div>

  {{-- Langkah 3: gambaran halaman setelah pengajuan terkirim. Halaman aslinya letters/confirmation. --}}
  <div id="step-3" class="flex animate-rise flex-col gap-4.5" hidden>
    <x-baak.heading title="Terkirim" description="Gambaran halaman yang muncul setelah pengajuan Anda dikirim" />
    <x-mahasiswa.stepper :current="3" interactive />
    <x-mahasiswa.callout title="Ini baru pratinjau, surat belum dikirim" icon="info-blue-17" tone="blue">Lengkapi formulir, lalu tekan Kirim pengajuan untuk mendapat nomor pengajuan</x-mahasiswa.callout>

    <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
      <x-baak.card class="flex flex-col gap-4.5 px-5 py-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <p class="text-note font-semibold text-baak-green">Nomor pengajuan</p>
            <p class="mt-0.5 text-heading font-bold text-baak-placeholder">Muncul setelah dikirim</p>
          </div>
          <x-baak.badge label="Pratinjau" class="!bg-baak-lock !text-baak-lock-ink" />
        </div>
        <div class="h-px bg-baak-line"></div>
        <dl class="grid gap-x-4 gap-y-4.5 sm:grid-cols-2">
          <x-baak.field label="Jenis surat"><span id="preview-type">{{ $types[$selected]['name'] }}</span></x-baak.field>
          <x-baak.field label="Dikirim pada"><span class="font-medium text-baak-placeholder">Belum dikirim</span></x-baak.field>
          <x-baak.field label="Pemohon">{{ $auto['student_name'] }}</x-baak.field>
          <x-baak.field label="Keperluan"><span id="preview-purpose">Belum diisi</span></x-baak.field>
        </dl>
        <div class="h-px bg-baak-line"></div>
        <div>
          <x-baak.button large variant="primary" icon="back-green-16" data-go-step="2" class="[&_img]:brightness-0 [&_img]:invert">Kembali ke formulir</x-baak.button>
        </div>
      </x-baak.card>

      <x-mahasiswa.side eyebrow="Setelah pengajuan" title="Apa selanjutnya?">
        <x-mahasiswa.tip icon="shield-green-16" title="BAAK memeriksa pengajuan">Pantau jika ada data yang harus diperbaiki</x-mahasiswa.tip>
        <x-mahasiswa.tip icon="download-soft-16" title="Unduh surat setelah terbit">Surat dapat diunduh dari detail pengajuan setelah diterbitkan</x-mahasiswa.tip>
      </x-mahasiswa.side>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      const steps = [1, 2, 3].map((number) => document.getElementById(`step-${number}`));
      const names = @json(array_map(fn($type) => $type['name'], $types));
      const category = document.getElementById('form-category');
      const radios = [...document.querySelectorAll('input[name="selected_type"]')];

      // Hanya isian jenis surat terpilih yang aktif, sehingga jenis lain tidak ikut divalidasi atau dikirim.
      function selectType(code) {
        category.value = code;
        document.querySelectorAll('[data-type]').forEach((block) => {
          const match = block.dataset.type === code;
          block.hidden = !match;
          if ('fields' in block.dataset) {
            block.querySelectorAll('input, select, textarea').forEach((field) => { field.disabled = !match; });
          }
        });
      }

      // Langkah 3 menampilkan jenis surat dan keperluan yang sudah dipilih sejauh ini.
      function fillPreview() {
        const purpose = document.getElementById(`${category.value}-purpose_category`).value;
        const target = document.getElementById('preview-purpose');
        document.getElementById('preview-type').textContent = names[category.value];
        target.textContent = purpose || 'Belum diisi';
        target.classList.toggle('text-baak-placeholder', !purpose);
      }

      // Semua langkah boleh dibuka kapan saja. Pengajuan hanya terkirim lewat tombol Kirim pengajuan.
      function showStep(number) {
        if (number === 3) fillPreview();
        steps.forEach((step, position) => { step.hidden = position !== number - 1; });
        steps[number - 1].querySelector('[aria-current="step"] button').focus({ preventScroll: true });
        window.scrollTo({ top: 0 });
      }

      radios.forEach((radio) => radio.addEventListener('change', () => selectType(radio.value)));
      document.querySelectorAll('[data-go-step]').forEach((button) => {
        button.addEventListener('click', () => showStep(Number(button.dataset.goStep)));
      });
      selectType(radios.find((radio) => radio.checked).value);
    })();
  </script>
@endpush
