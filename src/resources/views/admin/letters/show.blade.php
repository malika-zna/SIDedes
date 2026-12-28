@extends('layouts.admin', ['breadcrumb' => 'Seluruh surat', 'active' => 'queue'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\LetterTemplate;

    $data = BaakUi::letter($letter);
    $issued = $data->status === 'Terbit';
    $hrd = LetterTemplate::book($letter->category) === 'HRD';
    $history = collect($activity)->map(fn($event) => [
      'title' => $event->action, 'text' => $event->actor . ', ' . BaakUi::dateTime($event->created_at), 'tone' => 'done', 'icon' => 'check-success-18', 'current' => false,
    ])->all();
  @endphp

  <x-baak.heading title="Detail surat" description="Riwayat penanganan surat dari pengajuan hingga terbit" />
  <x-baak.banner :title="$data->title" :letter="$data" :badges="[$data->status]" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <div class="flex flex-col items-start gap-[18px]">
      <x-baak.card class="flex w-full flex-col gap-[13px] px-[19px] py-[17px]">
        <x-baak.section-title title="Riwayat penanganan" description="Pelaku dan waktu setiap perubahan" />
        <x-mahasiswa.timeline :steps="$history" />
        @if($issued)
          <div class="flex flex-wrap items-center justify-between gap-2 rounded-[20px] border border-[#d6ecda] bg-[#eef9f0] px-3.5 py-3">
            <x-baak.field label="Nomor surat">{{ $data->number }}</x-baak.field>
            <x-baak.button :href="route('letters.pdf', $data->id) . '?lihat=1'" target="_blank" rel="noopener" icon="chevron-green-16">Lihat surat</x-baak.button>
          </div>
        @endif
      </x-baak.card>
      <x-baak.button :href="BaakUi::url('/letters')" icon="back-green-16">Kembali ke seluruh surat</x-baak.button>
    </div>
    <x-baak.details :letter="$data" :issued="$issued" :unit="$hrd ? 'HRD' : 'BAAK'" :noun="$hrd ? 'permohonan' : 'pengajuan'" />
  </div>
@endsection
