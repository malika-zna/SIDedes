@extends('layouts.mahasiswa', ['breadcrumb' => 'Pengajuan saya', 'active' => 'letters'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\LetterForm;
    use App\Support\MahasiswaUi;

    $isPreview = BaakUi::isPreview();
    $data = BaakUi::letter($letter);
    $draft = $data->status === 'Draft';
    $code = isset(LetterForm::types(false)[$letter->category]) ? $letter->category : 'AK';
    $auto = LetterForm::auto(auth()->user() ?? $previewUser, $waket3 ?? null, $kaprodi ?? null, $activeAcademicYear ?? null);
    $sections = LetterForm::sections($code, $auto, ($letter->details_data ?? []) + ['purpose_category' => $letter->purpose]);
  @endphp

  <x-baak.heading :title="$draft ? 'Lengkapi pengajuan' : 'Perbaiki pengajuan'"
    :description="$draft ? 'Lengkapi formulir lalu kirim agar BAAK bisa memeriksanya' : 'Perbaiki isian sesuai catatan BAAK. Isian sebelumnya tetap tersimpan.'" />
  <x-mahasiswa.banner :title="$data->title" :reference="$data->ref" :status="$data->status" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="px-[22px] py-5">
      <form method="{{ $isPreview ? 'GET' : 'POST' }}" class="flex flex-col gap-[13px]"
        action="{{ $isPreview ? url("/preview/letters/{$data->id}/resubmit-confirmation") : route('letters.update', $data->id) }}">
        @if($isPreview)
          <input type="hidden" name="role" value="MAHASISWA">
          <input type="hidden" name="resubmitted" value="1">
        @else
          @csrf
          @method('PUT')
          <input type="hidden" name="category" value="{{ $code }}">
        @endif

        @if($data->note)
          <x-mahasiswa.callout title="Catatan BAAK" icon="info-blue-17" tone="blue">{{ $data->note }}</x-mahasiswa.callout>
        @endif
        @include('mahasiswa.letters.partials.fields', ['prefix' => $code, 'named' => !$isPreview])
        @include('mahasiswa.letters.partials.closing', ['notes' => old('notes', LetterForm::notes($letter)), 'named' => !$isPreview])
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button large :href="MahasiswaUi::letterUrl($data->id)" icon="back-green-16">Kembali ke status</x-baak.button>
          <x-baak.button large type="submit" variant="primary" icon="send-form-16">{{ $draft ? 'Kirim pengajuan' : 'Kirim ulang pengajuan' }}</x-baak.button>
        </div>
      </form>
    </x-baak.card>

    <x-mahasiswa.side :eyebrow="$draft ? 'Sebelum mengirim' : 'Sebelum kirim ulang'" :title="$draft ? 'Periksa kembali data' : 'Periksa perbaikan'">
      <p class="text-[13px]/[18px] text-baak-muted">{{ $draft ? 'Pastikan semua kolom bertanda * sudah terisi' : 'Pastikan semua yang diminta pada catatan BAAK sudah diperbaiki' }}</p>
      <div class="h-px bg-baak-line"></div>
      <x-mahasiswa.tip icon="info-green-16" title="Data akademik tidak sesuai?">Hubungi BAAK sebelum meneruskan pengajuan</x-mahasiswa.tip>
      <x-mahasiswa.tip icon="edit-soft-16" title="Nomor tetap sama">{{ $draft ? 'Pengajuan' : 'Perbaikan' }} dikirim dengan nomor {{ $data->ref }}. Anda tidak perlu membuat pengajuan baru.</x-mahasiswa.tip>
    </x-mahasiswa.side>
  </div>
@endsection
