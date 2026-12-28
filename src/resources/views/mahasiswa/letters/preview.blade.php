@extends('layouts.mahasiswa', ['breadcrumb' => 'Pengajuan saya', 'active' => 'letters'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\LetterTemplate;
    use App\Support\MahasiswaUi;
    use Illuminate\View\ComponentAttributeBag;

    $data = BaakUi::letter($letter);
    $issued = $data->status === 'Terbit';
  @endphp

  <x-baak.heading :title="'Pratinjau ' . $data->title" :description="'Lihat contoh surat untuk pengajuan ' . $data->ref . ($issued ? ' sebelum mengunduh' : '')">
    <x-baak.button large :href="MahasiswaUi::letterUrl($data->id)" icon="back-green-16">Kembali ke status</x-baak.button>
    @if($issued)
      <x-baak.button large variant="primary" icon="download-white-18" :attributes="new ComponentAttributeBag(MahasiswaUi::download($data->id))">Unduh PDF</x-baak.button>
    @endif
  </x-baak.heading>

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="overflow-hidden">
      <div class="flex items-center gap-2.5 px-4 py-2.5">
        <span class="rounded-[10px] bg-baak-soft p-[7px]"><x-baak.icon name="doc-green-17" /></span>
        <h2 class="min-w-0 flex-1 truncate text-[13px]/[18px] font-semibold">{{ $data->file }}</h2>
        <x-baak.badge label="Halaman 1 dari 1" class="!bg-baak-head !text-baak-menu" />
      </div>
      <div class="bg-[#e6f2ed] px-3 py-4">
        {{-- Isi surat diambil dari app/Support/LetterTemplate.php, sama dengan PDF yang diterbitkan. --}}
        <x-baak.surat :doc="LetterTemplate::document($letter)" tag="CONTOH  /  TIDAK BERLAKU" :number="$letter->number ?? 'dibuat saat surat terbit'"
          :date="BaakUi::date($issued ? $data->issued_at : now(), 'j F Y')" :signature="$data->signature" />
      </div>
    </x-baak.card>

    <x-mahasiswa.side eyebrow="Informasi dokumen" title="Rincian surat">
      @php [$label, $tone, $icon] = MahasiswaUi::statusBadge($data->status); @endphp
      <div><x-baak.badge :label="$label" :tone="$tone" :icon="$icon" class="gap-[5px]" /></div>
      <dl class="flex flex-col gap-[15px]">
        <x-baak.field label="Pemohon">{{ $data->applicant }}</x-baak.field>
        <div class="h-px bg-baak-line" role="presentation"></div>
        <x-baak.field label="Keperluan">{{ $data->purpose }}</x-baak.field>
        @if($data->recipient !== '—')<x-baak.field label="Ditujukan kepada">{{ $data->recipient }}</x-baak.field>@endif
        <x-baak.field label="Unit pemroses">BAAK</x-baak.field>
        @if($issued)<x-baak.field label="Tanggal terbit">{{ BaakUi::date($data->issued_at, 'j F Y') }}</x-baak.field>@endif
      </dl>
      <div class="rounded-[18px] bg-baak-head px-2.5 py-2 text-[12px]/[17px]">
        <p class="font-bold">Dokumen contoh</p>
        <p class="mt-[3px] text-[11px]/[16px] text-baak-muted">Pratinjau ini tidak berlaku sebagai surat resmi</p>
      </div>
    </x-mahasiswa.side>
  </div>
@endsection
