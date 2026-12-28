@php
  use App\Support\BaakUi;

  $tab = in_array(request('status'), ['Perlu revisi', 'Diverifikasi'], true) ? request('status') : 'Menunggu';
  $onlyResubmitted = request('sub') === 'resubmitted';
  $oldestFirst = request('sort') === 'oldest';

  $inTab = collect($letters)->filter(fn($item) => BaakUi::status($item->status) === $tab);
  $visible = $onlyResubmitted ? $inTab->filter(fn($item) => !empty($item->is_resubmitted)) : $inTab;
  $visible = $oldestFirst ? $visible->sortBy('created_at') : $visible;
  $rows = BaakUi::paginate($visible->values(), 6);

  $tabs = [
    'Menunggu' => "Menunggu ({$stats['pending']})",
    'Perlu revisi' => "Perlu revisi ({$stats['revision']})",
    'Diverifikasi' => "Diverifikasi ({$stats['processing']})",
  ];
  $queueUrl = fn(array $query = []) => BaakUi::url('/letters', $query + [
    'status' => $tab,
    'sub' => $onlyResubmitted ? 'resubmitted' : null,
    'sort' => $oldestFirst ? 'oldest' : null,
  ]);
@endphp

<x-baak.heading title="Antrean verifikasi" description="Tinjau pengajuan mahasiswa sebelum meminta revisi atau menerbitkan surat" />

<div class="grid gap-3.5 sm:grid-cols-3">
  <x-baak.stat label="Menunggu verifikasi" :value="$stats['pending']" icon="clock-amber-16" tone="amber" />
  <x-baak.stat label="Perlu revisi" :value="$stats['revision']" icon="edit-red-16" tone="red" />
  <x-baak.stat label="Surat terbit" :value="$stats['issued']" icon="send-success-16" tone="green" />
</div>

<x-baak.card class="overflow-hidden">
  <div class="flex flex-col gap-[13px] px-[18px] py-3.5">
    <x-baak.section-title title="Pengajuan akademik" :description="$onlyResubmitted
      ? 'Tinjau pengajuan yang dikirim ulang setelah mahasiswa melakukan perbaikan'
      : 'Pilih pengajuan untuk melihat data mahasiswa dan meninjau berkas'" />
    <div class="flex flex-wrap items-center justify-between gap-2">
      <nav aria-label="Status pengajuan" class="flex flex-wrap gap-2">
        @foreach($tabs as $value => $label)
          <x-baak.tab :href="BaakUi::url('/letters', ['status' => $value])" :active="$tab === $value">{{ $label }}</x-baak.tab>
        @endforeach
      </nav>
      <a href="{{ $queueUrl(['sort' => $oldestFirst ? null : 'oldest']) }}"
        class="inline-flex items-center gap-[7px] rounded-[17.5px] border border-baak-border bg-white px-[13px] py-2 text-[12px]/[17px] font-medium text-baak-muted transition hover:bg-baak-box">
        <x-baak.icon name="calendar-15" />{{ $oldestFirst ? 'Terlama lebih dulu' : 'Terbaru lebih dulu' }}
      </a>
    </div>
    @if($onlyResubmitted)
      <div class="flex flex-wrap items-center gap-2.5 rounded-[20px] bg-baak-box px-2.5 py-2 text-[12px]/[17px]">
        <span class="font-semibold text-baak-menu">Filter dalam {{ $tab }}:</span>
        <x-baak.badge label="Dikirim ulang" />
        <a href="{{ BaakUi::url('/letters', ['status' => $tab]) }}" class="font-semibold text-baak-green underline">Hapus filter</a>
      </div>
    @endif
  </div>

  <x-baak.table :columns="['No. pengajuan' => 155, 'Jenis surat' => null, 'Pemohon' => 185, 'Tanggal masuk' => 111, 'Status' => 94, 'Tindakan' => 51]"
    :empty="$rows->isEmpty() ? 'Tidak ada pengajuan pada kategori ini' : null">
    @foreach($rows as $item)
      <tr @class(['bg-baak-row' => $loop->first])>
        <td class="font-semibold text-baak-green">{{ BaakUi::reference($item) }}</td>
        <td class="font-semibold text-baak-ink">{{ $item->title }}</td>
        <td>
          <span class="flex items-center gap-2">
            <span class="truncate">{{ $item->applicant_name }}</span>
            @if(!empty($item->is_resubmitted) && $tab === 'Menunggu')
              <a href="{{ $queueUrl(['sub' => 'resubmitted']) }}" title="Tampilkan yang dikirim ulang saja"><x-baak.badge label="Dikirim ulang" class="!px-[7px] !py-[3px]" /></a>
            @endif
          </span>
          @if(!empty($item->is_resubmitted) && !empty($item->resubmitted_at) && $tab === 'Menunggu')
            <span class="mb-2 block text-[11px]/[16px] font-medium">{{ BaakUi::date($item->resubmitted_at, 'j M Y, H.i') }} WIB</span>
          @endif
        </td>
        <td>{{ BaakUi::date($item->created_at) }}</td>
        <td><x-baak.badge :label="BaakUi::status($item->status)" /></td>
        <td>
          <x-baak.row-action :href="BaakUi::isPreview() && !empty($item->is_resubmitted)
            ? BaakUi::url('/letters/' . $item->id . '/verify', ['resubmitted' => 1])
            : BaakUi::letterUrl($item->id, 'verify')" :about="BaakUi::reference($item)">Tinjau</x-baak.row-action>
        </td>
      </tr>
    @endforeach
  </x-baak.table>
  <x-baak.pager :rows="$rows" :noun="'pengajuan ' . mb_strtolower($tab)" :filtered-from="$onlyResubmitted ? $inTab->count() : null" />
</x-baak.card>
