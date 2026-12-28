@extends('layouts.hrd', ['breadcrumb' => 'Permohonan pegawai', 'active' => 'queue'])

@section('content')
  @php
    use App\Support\BaakUi;
    $data = BaakUi::letter($letter);
  @endphp

  <x-baak.heading title="Perbaiki permohonan" description="Lengkapi data pegawai sesuai catatan. Isian sebelumnya tetap tersimpan." />
  <x-baak.banner :title="$data->title" :letter="$data" :badges="[$data->status]" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="px-[19px] py-[17px]">
      <form method="POST" action="{{ BaakUi::isPreview() ? '#' : route('letters.update', $data->id) }}" @if(BaakUi::isPreview()) data-preview-form @endif class="flex flex-col gap-[13px]">
        @csrf
        @method('PATCH')
        @if($data->note)<x-baak.note title="Catatan HRD" icon="info-blue-17" tone="blue">{{ $data->note }}</x-baak.note>@endif
        @include('hrd.letters.partials.form', ['values' => $letter])
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button :href="BaakUi::letterUrl($data->id, 'hrd-review')" icon="back-green-16">Kembali ke detail</x-baak.button>
          <x-baak.button type="submit" variant="primary" icon="send-white-16">Simpan perbaikan</x-baak.button>
        </div>
      </form>
    </x-baak.card>
    <x-baak.details :letter="$data" unit="HRD" noun="permohonan" />
  </div>
@endsection
