{{-- Bukti penerbitan untuk BAAK dan HRD. Butuh: $role, $letter --}}
@php
  use App\Support\BaakUi;

  $isPreview = BaakUi::isPreview();
  $data = BaakUi::letter($letter);
  $hrd = $role === 'HRD';
  $noun = $hrd ? 'permohonan' : 'pengajuan';
  $wet = $data->signature === 'Basah';
  $pdf = $isPreview ? BaakUi::letterUrl($data->id, ($hrd ? 'hrd-' : '') . 'template-preview') : route('letters.pdf', $data->id);
@endphp

<x-baak.heading title="Surat berhasil diterbitkan" :description="$wet && !$data->picked_up_at ? $data->title . ' siap dicetak dan ditandatangani' : ($hrd ? $data->title . ' tersedia di daftar Surat terbit' : $data->title . ' kini tersedia untuk mahasiswa di Pengajuan saya')" />
<x-baak.banner :title="$data->title . ' telah terbit'" :letter="$data" :badges="['Terbit']" icon="send-white-22" plain />

<div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
  <x-baak.card class="flex flex-col gap-4 px-[19px] py-[17px]">
    <x-baak.section-title title="Bukti penerbitan" :description="($hrd ? 'Permohonan' : 'Pengajuan') . ' ini telah selesai diproses oleh ' . $role" />
    <dl class="grid gap-4 sm:grid-cols-2">
      <x-baak.field label="Nomor {{ $noun }}">{{ $data->ref }}</x-baak.field>
      <x-baak.field label="Waktu terbit">{{ BaakUi::dateTime($data->issued_at) }}</x-baak.field>
      <x-baak.field label="Diterbitkan oleh">{{ $data->issuer ? "{$data->issuer}, {$role}" : $role }}</x-baak.field>
      <x-baak.field label="Nomor surat">{{ $data->number ?? '—' }}</x-baak.field>
      <x-baak.field label="Tanda tangan">{{ $data->signature ?? '—' }}</x-baak.field>
    </dl>
    <div class="h-px bg-baak-line"></div>
    <div class="flex flex-wrap items-center gap-2.5 rounded-[22px] border border-[#d6ecda] bg-[#eef9f0] px-[13px] py-3">
      <span class="rounded-[13px] bg-[#dff4e3] p-2"><x-baak.icon name="doc-success-18" /></span>
      <div class="min-w-0 flex-1">
        <h3 class="truncate text-[14px]/[20px] font-bold">{{ $data->file }}</h3>
        <p class="mt-0.5 text-[12px]/[17px] text-baak-muted">{{ $wet ? 'Cetak berkas ini untuk ditandatangani' : 'Berkas PDF surat' }}</p>
      </div>
      <x-baak.button :href="$isPreview ? $pdf : $pdf . '?lihat=1'" target="_blank" rel="noopener" icon="chevron-green-16">Lihat surat</x-baak.button>
      @unless($isPreview)<x-baak.button :href="$pdf" icon="download-green-16">Unduh</x-baak.button>@endunless
    </div>

    @if($wet)
      <div class="flex flex-wrap items-center justify-between gap-3 rounded-[22px] bg-baak-head px-[13px] py-3">
        <x-baak.tip icon="inbox-green-16" tone="bg-white" :title="$data->picked_up_at ? 'Surat sudah diambil' : 'Menunggu diambil di ' . ($hrd ? 'HRD' : 'loket')">
          {{ $data->picked_up_at ? BaakUi::dateTime($data->picked_up_at) : 'Catat saat surat diserahkan, pengganti kolom Ket di buku agenda' }}
        </x-baak.tip>
        @if(!$data->picked_up_at && !$isPreview)
          <form method="POST" action="{{ route('letters.pickup', $data->id) }}">
            @csrf
            <x-baak.button type="submit" variant="primary" icon="check-white-16">Tandai sudah diambil</x-baak.button>
          </form>
        @endif
      </div>
    @endif

    <div class="h-px bg-baak-line"></div>
    <div class="flex flex-wrap items-center justify-between gap-2">
      <x-baak.button :href="BaakUi::url('/letters')">{{ $hrd ? 'Kembali ke permohonan' : 'Kembali ke antrean' }}</x-baak.button>
      <x-baak.button :href="BaakUi::url('/letters', ['status' => 'Terbit'])" variant="primary" icon="chevron-white-16">Buka surat terbit</x-baak.button>
    </div>
  </x-baak.card>

  <x-baak.details :letter="$data" :noun="$noun" issued />
</div>
