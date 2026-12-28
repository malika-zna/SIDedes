@extends('layouts.hrd', ['breadcrumb' => 'Permohonan pegawai', 'active' => 'queue'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\LetterTemplate;

    $data = BaakUi::letter($letter);
    $again = $data->resubmitted && $data->status === 'Menunggu';
    $changedRecipient = ($data->previous_recipient ?? '') !== ($letter->recipient ?? '');
    [$before, $after, $changed] = $changedRecipient
      ? [$data->previous_recipient ?: 'Belum diisi', $data->recipient, 'Ditujukan kepada']
      : [$data->previous_detail ?? '—', $data->detail, 'Keterangan tambahan'];
    $noRecipient = $data->recipient === '—';
    $blocked = $noRecipient && LetterTemplate::needsRecipient($data->category);
    // Bandingkan isian permohonan dengan data pegawai yang tersimpan.
    $differs = $employee ? array_filter([
      $employee->name !== $data->name ? "nama {$employee->name}" : null,
      $employee->unit !== $data->unit ? "unit kerja {$employee->unit}" : null,
      $employee->position !== $data->position ? "jabatan {$employee->position}" : null,
    ]) : [];
  @endphp

  <x-baak.heading :title="$again ? 'Detail tinjauan ulang' : 'Detail tinjauan'" :description="$again
    ? 'Bandingkan isian sebelum dan sesudah revisi sebelum melanjutkan ke pratinjau'
    : 'Cocokkan data kepegawaian dan identifikasi bagian yang masih perlu dilengkapi'" />
  <x-baak.banner :title="$data->title" :letter="$data" :badges="$again ? ['Dikirim ulang', $data->status] : [$data->status]" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <div class="flex flex-col items-start gap-[18px]">
      <x-baak.card class="flex w-full flex-col gap-[13px] px-[19px] py-[17px]">
        @if($again)
          <x-baak.section-title :title="'Perbandingan ' . mb_strtolower($changed)" :description="'Periksa kolom ' . $changed . ' yang sudah diperbaiki'" />
          @if($data->note)<x-baak.note title="Catatan HRD sebelumnya" icon="edit-blue-16" tone="blue">{{ $data->note }}</x-baak.note>@endif
          <div class="grid gap-3 text-[13px]/[18px] sm:grid-cols-2">
            <div class="flex flex-col gap-2 rounded-[22px] border border-baak-border bg-baak-box px-[13px] py-3">
              <h3 class="text-[12px]/[20px] font-bold text-baak-menu">Sebelum revisi</h3>
              <p class="text-[15px]/[21px] font-bold break-words whitespace-pre-line">{{ $before }}</p>
              @if($before === 'Belum diisi')<p class="text-[12px]/[17px] text-baak-muted">Penerima surat belum dicantumkan</p>@endif
            </div>
            <div class="flex flex-col gap-2 rounded-[22px] border border-[#d6ecda] bg-[#eef9f0] px-[13px] py-3">
              <h3 class="text-[12px]/[20px] font-bold text-[#24633a]">Sesudah revisi</h3>
              <p class="text-[15px]/[21px] font-bold break-words whitespace-pre-line text-[#24633a]">{{ $after }}</p>
              @if($changedRecipient)<p class="text-[12px]/[17px] text-baak-muted">Sesuai dengan penerima pada draf surat</p>@endif
            </div>
          </div>
          <div class="h-px bg-baak-line"></div>
        @endif

        <x-baak.section-title :title="$again ? 'Data kepegawaian' : 'Tinjau data pegawai'" :description="$again ? null : 'Periksa ringkasan data kepegawaian yang diambil dari profil pegawai'" />
        <div class="flex flex-col gap-2.5 rounded-[22px] border border-baak-border bg-baak-box px-[13px] py-3">
          <div class="flex items-center gap-2.5">
            <span class="rounded-[13px] bg-baak-soft p-2"><x-baak.icon name="doc-green-20" /></span>
            <div class="min-w-0 flex-1">
              <h3 class="text-[14px]/[20px] font-bold">Ringkasan data kepegawaian</h3>
              <p class="text-[12px]/[17px] text-baak-muted">Sumber: {{ $employee ? 'profil kepegawaian SIDedes' : 'isian permohonan' }}</p>
            </div>
            @if($employee)<x-baak.badge :label="$differs ? 'Berbeda dari profil' : 'Data sesuai'" :tone="$differs ? 'amber' : 'green'" />@endif
          </div>
          <dl class="grid gap-x-4 gap-y-2.5 sm:grid-cols-2">
            <x-baak.field label="Nama lengkap">{{ $data->name }}</x-baak.field>
            <x-baak.field label="ID pegawai">{{ $data->nim }}</x-baak.field>
            <x-baak.field label="Unit kerja">{{ $data->unit }}</x-baak.field>
            <x-baak.field label="Jabatan">{{ $data->position }}</x-baak.field>
          </dl>
        </div>
        @if($differs)
          <x-baak.note title="Data berbeda dari profil pegawai" icon="info-blue-17" tone="blue">Di profil tersimpan {{ implode(', ', $differs) }}. Profil diperbarui jika permohonan ini diverifikasi.</x-baak.note>
        @endif

        @unless($again)
        <div class="h-px bg-baak-line"></div>
        <x-baak.section-title title="Keperluan surat" description="Periksa informasi yang dibutuhkan untuk menyiapkan surat" />
        <dl class="grid gap-x-4 gap-y-[13px] sm:grid-cols-2">
          <x-baak.field label="Kategori keperluan">{{ $data->purpose }}</x-baak.field>
          <x-baak.field label="Ditujukan kepada">{{ $noRecipient ? 'Belum diisi' : $data->recipient }}</x-baak.field>
          <div class="sm:col-span-2"><x-baak.field label="Keterangan tambahan">{{ $data->detail }}</x-baak.field></div>
        </dl>
        @endunless
        @if($blocked && !in_array($data->status, ['Terbit', 'Perlu revisi'], true))
          <x-baak.note title="Penerima surat belum diisi" icon="edit-blue-16" tone="blue">Nama penerima diperlukan agar surat dapat ditujukan kepada pihak yang tepat</x-baak.note>
        @endif
        @if($data->status === 'Perlu revisi')
          <x-baak.note title="Catatan HRD" icon="info-blue-17" tone="blue">{{ $data->note }}</x-baak.note>
        @endif

        @include('shared.review-actions', ['role' => 'HRD', 'data' => $data, 'blocked' => $blocked, 'again' => $again, 'canEdit' => (int) ($letter->owner_id ?? 0) === (int) auth()->id()])
      </x-baak.card>
      <x-baak.button :href="BaakUi::url('/letters')" icon="back-green-16">Kembali ke permohonan</x-baak.button>
    </div>

    <x-baak.details :letter="$data" unit="HRD" noun="permohonan">
      <x-baak.note title="Diajukan" icon="clock-green-16">{{ BaakUi::dateTime($data->created_at) }}</x-baak.note>
      @if($again)<x-baak.note title="Perbaikan diterima" icon="clock-green-16" tone="success">{{ $data->resubmitted_at ? BaakUi::dateTime($data->resubmitted_at) : 'Permohonan kembali menunggu tinjauan HRD' }}</x-baak.note>@endif
    </x-baak.details>
  </div>
@endsection
