@php
  use App\Support\BaakUi;

  $tab = in_array(request('status'), ['Perlu revisi', 'Diverifikasi'], true) ? request('status') : 'Menunggu';
  $onlyResubmitted = request('sub') === 'resubmitted';
  $newestFirst = request('sort') === 'newest';
  $term = is_string(request('q')) ? trim(request('q')) : '';

  $inTab = collect($letters)->filter(fn($item) => BaakUi::status($item->status) === $tab);
  $visible = $onlyResubmitted ? $inTab->filter(fn($item) => !empty($item->is_resubmitted)) : $inTab;
  $visible = BaakUi::search($visible->map(function ($item) {
    $item->ref = BaakUi::reference($item);

    return $item;
  })->values(), $term, ['ref', 'title', 'applicant_name']);
  $since = fn($item) => $item->resubmitted_at ?? $item->created_at;
  // Yang paling lama menunggu tampil lebih dulu supaya tidak terlewat.
  $visible = $newestFirst ? $visible->sortByDesc($since) : $visible->sortBy($since);
  $rows = BaakUi::paginate($visible->values(), 6);

  $tabs = [
    'Menunggu' => "Menunggu ({$stats['pending']})",
    'Perlu revisi' => "Perlu revisi ({$stats['revision']})",
    'Diverifikasi' => 'Diverifikasi',
  ];
  $queueUrl = fn(array $query = []) => BaakUi::url('/letters', $query + [
    'status' => $tab,
    'sub' => $onlyResubmitted ? 'resubmitted' : null,
    'sort' => $newestFirst ? 'newest' : null,
  ]);
@endphp

<x-baak.heading title="Antrean verifikasi" description="Tinjau pengajuan mahasiswa sebelum meminta revisi atau menerbitkan surat" />

<div class="grid grid-cols-3 gap-2.5 sm:gap-4">
  <x-baak.stat compact label="Menunggu verifikasi" :value="$stats['pending']" hint="Perlu Anda tinjau" icon="clock-amber-16" tone="amber" />
  <x-baak.stat compact label="Perlu revisi" :value="$stats['revision']" hint="Menunggu perbaikan mahasiswa" icon="edit-red-16" tone="red" />
  <x-baak.stat compact label="Surat terbit" :value="$stats['issued']" hint="Bisa diunduh atau diambil" icon="send-success-16" tone="green" />
</div>

<x-baak.card class="overflow-hidden">
  <div class="flex flex-col gap-3.5 px-5 py-3.5">
    <x-baak.section-title title="Pengajuan akademik" :description="$onlyResubmitted
      ? 'Tinjau pengajuan yang dikirim ulang setelah mahasiswa melakukan perbaikan'
      : 'Pilih pengajuan untuk melihat data mahasiswa dan meninjau berkas'" />
    <div class="flex flex-wrap items-center justify-between gap-2">
      <nav aria-label="Status pengajuan" class="flex flex-wrap gap-2">
        @foreach($tabs as $value => $label)
          <x-baak.tab :href="BaakUi::url('/letters', ['status' => $value])" :active="$tab === $value">{{ $label }}</x-baak.tab>
        @endforeach
      </nav>
      <x-baak.filters search="Cari nama atau nomor" width="205px" :options="['newest' => 'Terbaru lebih dulu']" option-name="sort" option-label="Terlama lebih dulu" />
    </div>
    @if($onlyResubmitted)
      <div class="flex flex-wrap items-center gap-2.5 rounded-control bg-baak-box px-2.5 py-2 text-note">
        <span class="font-semibold text-baak-menu">Filter dalam {{ $tab }}:</span>
        <x-baak.badge label="Dikirim ulang" />
        <a href="{{ BaakUi::url('/letters', ['status' => $tab]) }}" class="font-semibold text-baak-green underline">Hapus filter</a>
      </div>
    @endif
  </div>

  <x-baak.table min-width="980px" :columns="['No. pengajuan' => 155, 'Jenis surat' => null, 'Pemohon' => 185, 'Tanggal masuk' => 124, 'Status' => 94, 'Tindakan' => 51]"
    :empty="$rows->isEmpty() ? ($term !== '' ? 'Tidak ada pengajuan yang cocok dengan pencarian' : 'Tidak ada pengajuan pada kategori ini') : null">
    @foreach($rows as $item)
      <tr @class(['bg-baak-row' => $loop->first])>
        <td class="font-semibold text-baak-green">{{ BaakUi::reference($item) }}</td>
        <td class="font-semibold text-baak-ink">{{ $item->title }}</td>
        <td>
          <span class="flex items-center gap-2">
            <span class="truncate">{{ $item->applicant_name }}</span>
            @if(!empty($item->is_resubmitted))
              <a href="{{ $queueUrl(['sub' => 'resubmitted']) }}" title="Tampilkan yang dikirim ulang saja"><x-baak.badge label="Dikirim ulang" class="!px-[7px] !py-[3px]" /></a>
            @endif
          </span>
          @if(!empty($item->resubmitted_at))
            <span class="mb-2 block text-note font-medium">{{ BaakUi::date($item->resubmitted_at, 'j M Y, H.i') }} WIB</span>
          @endif
        </td>
        <td>
          <span>
            <span class="block">{{ BaakUi::date($item->created_at) }}</span>
            @if($tab === 'Menunggu')<span class="block text-note font-medium text-baak-amber-ink">{{ BaakUi::waiting($since($item)) }}</span>@endif
          </span>
        </td>
        <td><x-baak.badge :label="BaakUi::status($item->status)" /></td>
        <td>
          <x-baak.row-action :href="BaakUi::isPreview() && !empty($item->is_resubmitted)
            ? BaakUi::url('/letters/' . $item->id . '/verify', ['resubmitted' => 1])
            : BaakUi::letterUrl($item->id, 'verify')" :about="BaakUi::reference($item)">Tinjau</x-baak.row-action>
        </td>
      </tr>
    @endforeach
  </x-baak.table>
  <x-baak.pager :rows="$rows" :noun="'pengajuan ' . mb_strtolower($tab)" :filtered-from="$onlyResubmitted || $term !== '' ? $inTab->count() : null" />
</x-baak.card>
