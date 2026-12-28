@extends('layouts.admin', ['breadcrumb' => 'Konfigurasi surat', 'active' => 'settings'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\LetterTemplate;
    use App\Support\Officials;

    $isPreview = BaakUi::isPreview();
    $signers = array_map(fn($label) => $label[1], $template->book === 'HRD' ? ['KETUA' => Officials::LABELS['KETUA']] : Officials::LABELS);
  @endphp

  <x-baak.heading title="Ubah aturan surat" :description="'Atur nomor, penanda tangan, dan status untuk ' . $template->name" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="px-[19px] py-[17px]">
      <form method="POST" action="{{ $isPreview ? '#' : route('admin.settings.type.save', $template->code) }}" @if($isPreview) data-preview-form @endif class="flex flex-col gap-4">
        @csrf
        <x-baak.section-title :title="$template->name" :description="$template->book === 'HRD' ? 'Surat kepegawaian, diterbitkan HRD' : 'Surat akademik, diterbitkan BAAK'" />
        <div class="grid gap-x-3.5 gap-y-[13px] sm:grid-cols-2">
          <x-baak.input label="Kode nomor" name="number_code" :value="$template->number_code" maxlength="20" hint="Contoh: 2.3/SKT, sesuai buku agenda" data-number />
          <x-baak.input label="Penanda tangan" name="signer" :value="$template->signer" :options="$signers" />
          <x-baak.input label="Tanda tangan yang boleh dipilih" name="signature" :value="$template->signature" :options="LetterTemplate::SIGNATURES" />
          <x-baak.input label="Status" name="status" :value="$template->status" :options="['Aktif', 'Draf']" hint="Draf tidak muncul di formulir pengajuan" />
        </div>
        <x-baak.note title="Berlaku untuk surat berikutnya" icon="info-green-16">Surat yang sudah terbit tidak ikut berubah. Kalimat surat diubah {{ $template->book === 'HRD' ? 'HRD' : 'BAAK' }} di menu Template surat.</x-baak.note>
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button :href="BaakUi::url('/settings', $template->book === 'HRD' ? ['buku' => 'HRD'] : [])">Batal</x-baak.button>
          <x-baak.button type="submit" variant="primary" icon="shield-white-16">Simpan perubahan</x-baak.button>
        </div>
      </form>
    </x-baak.card>

    <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
      <p class="text-[12px]/[16px] font-semibold text-baak-green">Contoh nomor</p>
      <h2 class="text-[17px]/[24px] font-bold break-all">001.<span data-number-preview>{{ $template->number_code }}</span>/I/{{ now('Asia/Jakarta')->year + 1 }}</h2>
      <dl class="flex flex-col gap-[13px]">
        <x-baak.field label="Susunan nomor">[urut].[kode]/[bulan]/[tahun]</x-baak.field>
        <x-baak.field label="Perubahan terakhir">{{ $template->updated_by }}{{ $template->updated_at ? ', ' . BaakUi::date($template->updated_at, 'j F Y') : '' }}</x-baak.field>
      </dl>
    </x-baak.card>
  </div>
@endsection

@push('scripts')
  <script>
    document.querySelector('[data-number]').addEventListener('input', (event) => {
      document.querySelector('[data-number-preview]').textContent = event.target.value;
    });
  </script>
@endpush
