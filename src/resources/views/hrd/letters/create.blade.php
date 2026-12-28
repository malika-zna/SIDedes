@extends('layouts.hrd', ['breadcrumb' => 'Permohonan pegawai', 'active' => 'queue'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\LetterTemplate;
    $types = array_map(fn($t) => $t->name, LetterTemplate::of('HRD', activeOnly: true));
    $chosen = isset($types[old('category')]) ? old('category') : array_key_first($types);
  @endphp

  <x-baak.heading title="Catat permohonan" description="Masukkan permohonan surat dari dosen atau tenaga kependidikan" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="px-[19px] py-[17px]">
      <form method="POST" action="{{ BaakUi::isPreview() ? '#' : route('letters.store') }}" @if(BaakUi::isPreview()) data-preview-form @endif class="flex flex-col gap-[13px]">
        @csrf
        <x-baak.section-title title="Jenis surat" description="Pilih satu jenis surat kepegawaian" />
        <fieldset class="flex flex-wrap gap-2">
          <legend class="sr-only">Jenis surat</legend>
          @foreach($types as $code => $name)
            <label class="cursor-pointer rounded-[17.5px] border border-baak-border bg-white px-[14px] py-2 text-[13px]/[18px] font-semibold text-baak-muted transition hover:bg-baak-box has-checked:border-baak-green has-checked:bg-baak-soft has-checked:text-baak-green has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-baak-green">
              <input type="radio" name="category" value="{{ $code }}" required @checked($chosen === $code) class="sr-only" />{{ $name }}
            </label>
          @endforeach
        </fieldset>
        <div class="h-px bg-baak-line"></div>
        @include('hrd.letters.partials.form', ['values' => null])
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button :href="BaakUi::url('/letters')">Batal</x-baak.button>
          <x-baak.button type="submit" variant="primary" icon="send-white-16">Simpan permohonan</x-baak.button>
        </div>
      </form>
    </x-baak.card>

    <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
      <p class="text-[12px]/[16px] font-semibold text-baak-green">Setelah disimpan</p>
      <h2 class="text-[19px]/[27px] font-bold">Tinjau lalu terbitkan</h2>
      <x-baak.tip icon="inbox-green-16" title="Masuk ke daftar permohonan">Permohonan mendapat nomor dan berstatus Menunggu</x-baak.tip>
      <x-baak.tip icon="doc-green-16" title="Surat tugas untuk beberapa orang">Isi satu nama di kolom Nama pegawai, lalu tulis nama lainnya di Keterangan tambahan</x-baak.tip>
    </x-baak.card>
  </div>
@endsection
