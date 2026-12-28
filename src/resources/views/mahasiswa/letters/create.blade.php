@extends('layouts.mahasiswa', ['breadcrumb' => 'Ajukan surat', 'active' => 'create'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\LetterForm;
    use App\Support\MahasiswaUi;

    $isPreview = BaakUi::isPreview();
    $types = LetterForm::types();
    $auto = LetterForm::auto(auth()->user() ?? $previewUser, $waket3 ?? null, $kaprodi ?? null, $activeAcademicYear ?? null);

    // $source terisi saat mahasiswa memilih "Ajukan lagi dengan data ini" dari Arsip surat.
    $source = $source ?? null;
    $selected = old('category', $source->category ?? null);
    $selected = is_string($selected) && isset($types[$selected]) ? $selected : array_key_first($types);
    $startAtForm = $errors->any() || old('category') !== null || $source;
    $yearId = data_get($activeAcademicYear ?? null, 'id');
  @endphp

  {{-- Langkah 1: pilih jenis surat --}}
  <div id="step-1" class="flex flex-col gap-[19px]" @if($startAtForm) hidden @endif>
    <x-baak.heading title="Ajukan surat" description="Pilih jenis surat akademik yang sesuai dengan kebutuhan Anda" />
    <x-mahasiswa.stepper :current="1" />

    <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
      <x-baak.card class="flex flex-col gap-[13px] px-[22px] py-5">
        <div>
          <h2 class="text-[20px]/[28px] font-bold">Jenis surat akademik</h2>
          <p class="mt-1 text-[13px]/[18px] text-baak-muted">Pilih satu jenis surat untuk melanjutkan</p>
        </div>
        <div role="radiogroup" aria-label="Jenis surat akademik" class="flex flex-col gap-[13px]">
          @foreach($types as $code => $type)
            <label class="group relative flex cursor-pointer items-center gap-3 rounded-[22px] border border-baak-border bg-white px-[13px] py-3 transition hover:bg-baak-row has-checked:border-[#2f8a6a] has-checked:bg-baak-soft has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-baak-green">
              <input type="radio" name="selected_type" value="{{ $code }}" autocomplete="off" @checked($code === $selected) class="absolute size-px opacity-0" />
              <span class="shrink-0 rounded-[13px] bg-baak-box p-[9px] group-has-checked:bg-[#cbebdd]"><x-baak.icon :name="$type['icon']" /></span>
              <span class="min-w-0 flex-1">
                <span class="block text-[14px]/[20px] font-bold">{{ $type['name'] }}</span>
                <span class="mt-[3px] block text-[12px]/[17px] text-baak-muted">{{ $type['short'] }}</span>
              </span>
              <x-baak.icon name="radio-off-22" class="group-has-checked:hidden" />
              <x-baak.icon name="radio-on-22" class="hidden group-has-checked:block" />
            </label>
          @endforeach
        </div>
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button large :href="MahasiswaUi::url('/')" icon="back-green-16">Kembali ke dasbor</x-baak.button>
          <x-baak.button large id="to-form" variant="primary" icon-end="arrow-white-16">Lanjut ke formulir</x-baak.button>
        </div>
      </x-baak.card>

      @foreach($types as $code => $type)
        <div data-type="{{ $code }}" @if($code !== $selected) hidden @endif>
          <x-mahasiswa.side eyebrow="Jenis surat terpilih" :title="$type['name']">
            <p class="text-[13px]/[18px] text-baak-muted">{{ $type['desc'] }}</p>
            <div class="h-px bg-baak-line"></div>
            <x-mahasiswa.tip icon="brief-green-16" title="Contoh keperluan">{{ $type['example'] }}</x-mahasiswa.tip>
            <x-mahasiswa.tip icon="shield-green-16" title="Peninjauan oleh BAAK">{{ $type['unit'] }}</x-mahasiswa.tip>
          </x-mahasiswa.side>
        </div>
      @endforeach
    </div>
  </div>

  {{-- Langkah 2: isi formulir --}}
  <div id="step-2" class="flex flex-col gap-[19px]" @if(!$startAtForm) hidden @endif>
    @foreach($types as $code => $type)
      <div data-type="{{ $code }}" @if($code !== $selected) hidden @endif>
        <x-baak.heading :title="'Formulir ' . $type['name']" description="Periksa data akademik dan isi keperluan surat sebelum mengirim pengajuan" />
      </div>
    @endforeach
    <x-mahasiswa.stepper :current="2" />

    <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
      <x-baak.card class="px-[22px] py-5">
        {{-- Pada pratinjau, isian tidak diberi name agar tidak ikut terkirim. --}}
        <form method="{{ $isPreview ? 'GET' : 'POST' }}" action="{{ $isPreview ? url('/preview/letters/new/confirmation') : route('letters.store') }}"
          class="flex flex-col gap-[13px]">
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
            <div data-type="{{ $code }}" data-fields class="flex flex-col gap-[13px]" @if($code !== $selected) hidden @endif>
              @include('mahasiswa.letters.partials.fields', ['sections' => LetterForm::sections($code, $auto, $saved), 'prefix' => $code, 'named' => !$isPreview])
            </div>
          @endforeach

          @include('mahasiswa.letters.partials.closing', ['notes' => old('notes', $source ? LetterForm::notes($source) : ''), 'named' => !$isPreview])
          <div class="flex flex-wrap items-center justify-between gap-2">
            <x-baak.button large id="to-types" icon="back-green-16">Kembali</x-baak.button>
            <x-baak.button large type="submit" variant="primary" icon="send-form-16">Kirim pengajuan</x-baak.button>
          </div>
        </form>
      </x-baak.card>

      <x-mahasiswa.side eyebrow="Sebelum mengirim" title="Periksa kembali data">
        <p class="text-[13px]/[18px] text-baak-muted">Data mahasiswa, pejabat, dan tahun akademik terisi otomatis. Pastikan semuanya sudah sesuai</p>
        <div class="h-px bg-baak-line"></div>
        <x-mahasiswa.tip icon="info-green-16" title="Data akademik tidak sesuai?">Hubungi BAAK sebelum meneruskan pengajuan</x-mahasiswa.tip>
        <x-mahasiswa.tip icon="edit-soft-16" title="Lengkapi kolom bertanda *">Isian yang lengkap membantu BAAK menyiapkan surat lebih cepat</x-mahasiswa.tip>
      </x-mahasiswa.side>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      const steps = [document.getElementById('step-1'), document.getElementById('step-2')];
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

      function showStep(index) {
        steps.forEach((step, position) => { step.hidden = position !== index; });
        window.scrollTo({ top: 0 });
      }

      radios.forEach((radio) => radio.addEventListener('change', () => selectType(radio.value)));
      document.getElementById('to-form').addEventListener('click', () => showStep(1));
      document.getElementById('to-types').addEventListener('click', () => showStep(0));
      selectType(radios.find((radio) => radio.checked).value);
    })();
  </script>
@endpush
