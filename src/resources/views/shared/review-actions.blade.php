{{-- Tombol di halaman detail BAAK dan HRD, menyesuaikan status surat. Butuh: $role, $data, $canEdit, $blocked, $again (khusus HRD) --}}
@php
  use App\Support\BaakUi;
  $prefix = $role === 'HRD' ? 'hrd-' : '';
  $go = fn(string $action) => BaakUi::letterUrl($data->id, $prefix . $action);
@endphp
<div class="h-px bg-baak-line"></div>
<div class="flex flex-wrap items-center justify-between gap-2">
  @if($data->status === 'Terbit')
    <x-baak.button :href="$go('published')" variant="primary" icon="chevron-white-16">Lihat bukti penerbitan</x-baak.button>
  @elseif($data->status === 'Perlu revisi')
    <span class="text-[13px]/[18px] font-medium text-baak-muted">{{ $role === 'HRD' ? 'Lengkapi data sebelum ditinjau kembali' : 'Menunggu perbaikan dari mahasiswa' }}</span>
    @if(!empty($canEdit))<x-baak.button :href="BaakUi::url('/letters/' . $data->id . '/edit')" variant="primary" icon="edit-white-16">Perbaiki permohonan</x-baak.button>@endif
  @elseif($data->status === 'Diverifikasi')
    <x-baak.button :href="$go('request-revision')" icon="edit-green-16">Minta revisi</x-baak.button>
    <x-baak.button :href="$go('template-preview')" variant="primary" icon="chevron-white-16">Lanjut ke pratinjau</x-baak.button>
  @elseif($data->status === 'Menunggu' && !empty($blocked))
    <x-baak.button :href="$go('request-revision')" variant="primary" icon="edit-white-16">Minta revisi</x-baak.button>
    <x-baak.button variant="muted" icon="chevron-muted-16" class="!cursor-not-allowed" disabled>Lanjut ke pratinjau</x-baak.button>
  @elseif($data->status === 'Menunggu')
    <x-baak.button :href="$go('request-revision')" icon="edit-green-16">{{ !empty($again) ? 'Minta revisi lagi' : 'Minta revisi' }}</x-baak.button>
    @if(BaakUi::isPreview())
      <x-baak.button :href="$go('template-preview')" variant="primary" icon="chevron-white-16">Verifikasi &amp; lanjut ke pratinjau</x-baak.button>
    @else
      <form method="POST" action="{{ route('letters.approve', $data->id) }}">
        @csrf
        <x-baak.button type="submit" variant="primary" icon="chevron-white-16">Verifikasi &amp; lanjut ke pratinjau</x-baak.button>
      </form>
    @endif
  @endif
</div>
