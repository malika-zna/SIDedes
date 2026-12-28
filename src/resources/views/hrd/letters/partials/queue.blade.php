@php
  use App\Support\BaakUi;

  $tab = in_array(request('status'), ['Perlu revisi', 'Diverifikasi'], true) ? request('status') : 'Menunggu';
  $oldest = request('sort') === 'oldest';
  $visible = collect($letters)->filter(fn($item) => BaakUi::status($item->status) === $tab);
  $rows = BaakUi::paginate(($oldest ? $visible->sortBy('created_at') : $visible)->values(), 6);
  $tabs = [
    'Menunggu' => "Menunggu ({$stats['pending']})",
    'Perlu revisi' => "Perlu revisi ({$stats['revision']})",
    'Diverifikasi' => "Diverifikasi ({$stats['processing']})",
  ];
@endphp

<x-baak.heading title="Permohonan pegawai" description="Tinjau permohonan dosen dan tenaga kependidikan sebelum menerbitkan surat">
  <x-baak.button :href="BaakUi::url('/letters/create')" variant="primary" icon="plus-white-16">Catat permohonan</x-baak.button>
</x-baak.heading>

<div class="grid gap-3.5 sm:grid-cols-3">
  <x-baak.stat label="Menunggu tinjauan" :value="$stats['pending']" icon="clock-amber-16" tone="amber" />
  <x-baak.stat label="Perlu revisi" :value="$stats['revision']" icon="edit-red-16" tone="red" />
  <x-baak.stat label="Surat terbit" :value="$stats['issued']" icon="send-success-16" tone="green" />
</div>

<x-baak.card class="overflow-hidden">
  <div class="flex flex-col gap-[13px] px-[18px] py-3.5">
    <x-baak.section-title title="Daftar permohonan pegawai" description="Pilih permohonan untuk melihat data pegawai dan memeriksa kelengkapannya" />
    <div class="flex flex-wrap items-center justify-between gap-2">
      <nav aria-label="Status permohonan" class="flex flex-wrap gap-2">
        @foreach($tabs as $value => $label)
          <x-baak.tab :href="BaakUi::url('/letters', ['status' => $value])" :active="$tab === $value">{{ $label }}</x-baak.tab>
        @endforeach
      </nav>
      <a href="{{ BaakUi::url('/letters', ['status' => $tab, 'sort' => $oldest ? null : 'oldest']) }}"
        class="inline-flex items-center gap-[7px] rounded-[17.5px] border border-baak-border bg-white px-[13px] py-2 text-[12px]/[17px] font-medium text-baak-muted transition hover:bg-baak-box">
        <x-baak.icon name="calendar-15" />{{ $oldest ? 'Terlama lebih dulu' : 'Terbaru lebih dulu' }}
      </a>
    </div>
  </div>

  <x-baak.table :columns="['No. permohonan' => 155, 'Jenis surat' => null, 'Pemohon' => 235, 'Tanggal masuk' => 111, 'Status' => 94, 'Tindakan' => 51]"
    :empty="$rows->isEmpty() ? 'Tidak ada permohonan pada kategori ini' : null">
    @foreach($rows as $item)
      <tr @class(['bg-baak-row' => $loop->first])>
        <td class="font-semibold text-baak-green">{{ BaakUi::reference($item) }}</td>
        <td class="font-semibold text-baak-ink">{{ $item->title }}</td>
        <td>
          <span class="flex items-center gap-2">
            <span class="truncate">{{ $item->applicant_name }}</span>
            @if(!empty($item->is_resubmitted) && $tab === 'Menunggu')<x-baak.badge label="Dikirim ulang" class="!px-[7px] !py-[3px]" />@endif
          </span>
        </td>
        <td>{{ BaakUi::date($item->created_at) }}</td>
        <td><x-baak.badge :label="BaakUi::status($item->status)" /></td>
        <td><x-baak.row-action :href="BaakUi::letterUrl($item->id, 'hrd-review')" :about="BaakUi::reference($item)">Tinjau</x-baak.row-action></td>
      </tr>
    @endforeach
  </x-baak.table>
  <x-baak.pager :rows="$rows" :noun="'permohonan ' . mb_strtolower($tab)" />
</x-baak.card>
