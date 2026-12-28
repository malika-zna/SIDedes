{{-- Konfirmasi penerbitan untuk BAAK dan HRD. Butuh: $role, $letter --}}
@php
  use App\Support\BaakUi;
  use App\Support\LetterTemplate;
  use App\Support\Officials;

  $isPreview = BaakUi::isPreview();
  $data = BaakUi::letter($letter);
  $hrd = $role === 'HRD';
  $go = fn(string $action) => BaakUi::letterUrl($data->id, ($hrd ? 'hrd-' : '') . $action);
  $noun = $hrd ? 'permohonan' : 'pengajuan';
  $identity = collect([$data->name, $data->nim, $hrd ? $data->unit : $data->prodi])->reject(fn($value) => $value === '—')->implode(', ');
  $checks = array_filter([
    [$hrd ? 'Data pegawai telah diverifikasi' : 'Data mahasiswa telah diverifikasi', $identity],
    $data->recipient === '—' ? null : ['Penerima surat telah dilengkapi', $data->recipient],
    ['Draf dari template sudah siap', $data->file],
  ]);
  $signatures = [
    'Elektronik' => $hrd ? 'PDF langsung bisa diunduh setelah terbit' : 'Mahasiswa langsung bisa mengunduh PDF',
    'Basah' => 'Surat dicetak, ditandatangani, lalu diambil di ' . ($hrd ? 'HRD' : 'loket'),
  ];
  $signatures = array_intersect_key($signatures, array_flip(LetterTemplate::signatures($letter->category)));
  $signer = Officials::signer(LetterTemplate::find($letter->category)->signer ?? 'WAKET_3', $letter->details_data['prodi'] ?? null);
@endphp

<x-baak.heading title="Konfirmasi penerbitan" :description="$hrd ? 'Periksa sekali lagi sebelum menerbitkan surat untuk pegawai' : 'Periksa sekali lagi sebelum surat tersedia untuk mahasiswa'" />
<x-baak.banner :title="$data->title" :letter="$data" :badges="['Diverifikasi']" />

<div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
  <x-baak.card class="px-[19px] py-[17px]">
    <form method="POST" action="{{ $isPreview ? '#' : route($hrd ? 'hrd.letters.publish' : 'baak.letters.publish', $data->id) }}" @if($isPreview) data-preview-form @endif class="flex flex-col gap-4">
      @csrf
      <x-baak.section-title :title="'Terbitkan ' . $data->title . '?'" :description="'Surat akan diterbitkan untuk ' . $data->name . ' dari ' . $noun . ' ' . $data->ref" />

      <ul class="flex flex-col gap-2.5 rounded-[22px] border border-baak-border bg-baak-box px-[13px] py-3">
        @foreach($checks as [$title, $description])
          <li class="flex items-center gap-2.5">
            <span class="shrink-0 rounded-[11px] bg-[#dff4e3] p-[7px]"><x-baak.icon name="doc-success-17" /></span>
            <div class="min-w-0">
              <p class="text-[13px]/[18px] font-bold">{{ $title }}</p>
              <p class="mt-0.5 text-[12px]/[17px] break-words text-baak-muted">{{ $description }}</p>
            </div>
          </li>
        @endforeach
      </ul>

      <fieldset class="grid gap-2.5 sm:grid-cols-2">
        <legend class="mb-1.5 text-[13px]/[18px] font-bold">Tanda tangan</legend>
        @foreach($signatures as $value => $text)
          <label class="flex cursor-pointer items-start gap-2.5 rounded-[20px] border border-baak-border bg-white px-[13px] py-3 transition hover:bg-baak-row has-checked:border-baak-green has-checked:bg-baak-soft">
            <input type="radio" name="signature" value="{{ $value }}" required @checked(count($signatures) === 1 || old('signature') === $value) class="mt-px size-[18px] shrink-0 accent-baak-green" />
            <span>
              <span class="block text-[13px]/[18px] font-bold">{{ $value }}</span>
              <span class="block text-[12px]/[17px] text-baak-muted">{{ $text }}</span>
            </span>
          </label>
        @endforeach
      </fieldset>

      @if($signer->name === '')
        <x-baak.note title="Nama penanda tangan belum diisi" icon="info-blue-17" tone="blue">Nama {{ $signer->position }} masih kosong, jadi di surat hanya muncul garis titik-titik. Minta Admin mengisinya di Konfigurasi surat.</x-baak.note>
      @endif
      <x-baak.note title="Setelah diterbitkan" icon="send-green-16">Nomor surat dibuat otomatis dan isi surat tidak bisa diubah lagi</x-baak.note>
      <div class="h-px bg-baak-line"></div>
      <div class="flex flex-wrap items-center justify-between gap-2">
        <x-baak.button :href="$go('template-preview')">Kembali ke pratinjau</x-baak.button>
        <x-baak.button type="submit" variant="primary" icon="send-white-16">Ya, terbitkan surat</x-baak.button>
      </div>
    </form>
  </x-baak.card>

  <x-baak.details :letter="$data" :unit="$role" :noun="$noun" />
</div>
