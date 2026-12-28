@extends('layouts.baak', ['breadcrumb' => 'Antrean verifikasi', 'active' => 'queue'])

@section('content')
  @php
    use App\Support\BaakUi;

    $data = BaakUi::letter($letter);
    $issued = $data->status === 'Terbit';
    $detailLines = explode("\n", $data->detail);
    $warning = $data->warning ?? (in_array($data->detail, ['—', '-'], true) ? 'Pemohon belum mengisi keterangan tambahan' : null);
  @endphp

  <x-baak.heading title="Detail verifikasi" :description="$data->resubmitted
    ? 'Bandingkan keterangan sebelum dan sesudah revisi, lalu tentukan hasil pemeriksaan'
    : 'Cocokkan data mahasiswa dan keperluan surat sebelum memilih tindakan'" />

  <x-baak.banner :title="$data->title" :letter="$data" :badges="$data->resubmitted ? ['Dikirim ulang', $data->status] : [$data->status]" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <div class="flex flex-col items-start gap-[18px]">
      <x-baak.card class="flex w-full flex-col gap-[13px] px-[19px] py-[17px]">
        @if($data->resubmitted)
          <x-baak.section-title title="Perbandingan keterangan tambahan" description="Periksa apakah informasi yang diminta BAAK sudah ditambahkan" />
          @if($data->note)
            <x-baak.note title="Catatan BAAK sebelumnya" icon="edit-blue-16" tone="blue">{{ $data->note }}</x-baak.note>
          @endif
          <div class="grid gap-3 text-[13px]/[18px] sm:grid-cols-2">
            <div class="flex flex-col gap-2 rounded-[22px] border border-baak-border bg-baak-box px-[13px] py-3">
              <h3 class="text-[12px]/[20px] font-bold text-baak-menu">Sebelum revisi</h3>
              <p class="break-words whitespace-pre-line">{{ $data->previous_detail ?? '—' }}</p>
              @if($data->previous_warning)<p class="text-[12px]/[17px] text-baak-muted">{{ $data->previous_warning }}</p>@endif
            </div>
            <div class="flex flex-col gap-2 rounded-[22px] border border-[#d6ecda] bg-[#eef9f0] px-[13px] py-3">
              <div class="flex items-center justify-between gap-2">
                <h3 class="text-[12px]/[20px] font-bold text-[#24633a]">Sesudah revisi</h3>
                @if(BaakUi::isPreview())<x-baak.badge label="Data contoh" tone="green" class="!py-0.5" />@endif
              </div>
              <p class="break-words">{{ $detailLines[0] }}</p>
              @if(count($detailLines) > 1)
                <p class="text-[12px]/[20px] font-semibold break-words whitespace-pre-line text-[#24633a]">{{ implode("\n", array_slice($detailLines, 1)) }}</p>
              @endif
            </div>
          </div>
          <div class="h-px bg-baak-line"></div>
          <x-baak.section-title title="Data akademik terverifikasi" />
        @else
          <x-baak.section-title title="Tinjau berkas" description="Periksa ringkasan data akademik yang diambil dari profil mahasiswa" />
        @endif

        <div class="flex flex-col gap-2.5 rounded-[22px] border border-baak-border bg-baak-box px-[13px] py-3">
          <div class="flex items-center gap-2.5">
            <span class="rounded-[13px] bg-baak-soft p-2"><x-baak.icon name="doc-green-20" /></span>
            <div class="min-w-0 flex-1">
              <h3 class="text-[14px]/[20px] font-bold">Ringkasan data akademik</h3>
              <p class="text-[12px]/[17px] text-baak-muted">Sumber: profil mahasiswa SIDedes</p>
            </div>
            @if($data->nim !== '—')<x-baak.badge label="Data sesuai" />@endif
          </div>
          <dl class="grid gap-x-4 gap-y-2.5 sm:grid-cols-2">
            <x-baak.field label="Nama lengkap">{{ $data->name }}</x-baak.field>
            <x-baak.field label="NIM">{{ $data->nim }}</x-baak.field>
            <x-baak.field label="Program studi">{{ $data->prodi }}</x-baak.field>
            <x-baak.field label="Semester">{{ $data->semester }}</x-baak.field>
          </dl>
        </div>

        @unless($data->resubmitted)
          <div class="h-px bg-baak-line"></div>
          <x-baak.section-title title="Keperluan surat" description="Periksa informasi yang dibutuhkan untuk menyiapkan surat" />
          <dl class="grid gap-x-4 gap-y-[13px] sm:grid-cols-2">
            <x-baak.field label="Kategori keperluan">{{ $data->purpose }}</x-baak.field>
            <x-baak.field label="Ditujukan kepada">{{ $data->recipient }}</x-baak.field>
            <div class="sm:col-span-2"><x-baak.field label="Keterangan tambahan">{{ $data->detail }}</x-baak.field></div>
          </dl>
          @if($warning)
            <x-baak.note title="Keterangan belum lengkap" icon="edit-blue-16" tone="blue">{{ $warning }}</x-baak.note>
          @endif
        @endunless

        <div class="flex flex-wrap items-center justify-between gap-2">
          @if($issued)
            <x-baak.button :href="BaakUi::letterUrl($data->id, 'published')" variant="primary" icon="chevron-white-16">Lihat bukti penerbitan</x-baak.button>
          @elseif($data->resubmitted)
            <x-baak.button :href="BaakUi::letterUrl($data->id, 'request-revision')" icon="edit-green-16">Minta revisi lagi</x-baak.button>
            <x-baak.button :href="BaakUi::letterUrl($data->id, 'template-preview')" variant="primary" icon="chevron-white-16">Verifikasi &amp; lanjut ke pratinjau</x-baak.button>
          @else
            <x-baak.button :href="BaakUi::letterUrl($data->id, 'request-revision')" variant="primary" icon="edit-white-16">Minta revisi</x-baak.button>
            <x-baak.button :href="BaakUi::letterUrl($data->id, 'template-preview')" variant="muted" icon="chevron-muted-16">Lanjut ke pratinjau</x-baak.button>
          @endif
        </div>
      </x-baak.card>

      <x-baak.button :href="BaakUi::url('/letters')">Kembali ke antrean</x-baak.button>
    </div>

    <x-baak.details :letter="$data">
      @if($data->resubmitted && $data->resubmitted_at)
        <x-baak.note title="Perbaikan dikirim ulang" icon="clock-green-16" tone="success">{{ BaakUi::dateTime($data->resubmitted_at) }}</x-baak.note>
      @else
        <x-baak.note title="Diajukan" icon="clock-green-16">{{ BaakUi::dateTime($data->created_at) }}</x-baak.note>
      @endif
    </x-baak.details>
  </div>
@endsection
