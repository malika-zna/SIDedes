@php
  use App\Support\BaakUi;

  // Tanda tangan dan penyerahan belum dicatat di database, jadi datanya hanya ada pada data contoh.
  $hasDelivery = BaakUi::isPreview();
  $all = collect($letters)->map(function ($item) {
    $item->month = BaakUi::date($item->issued_at ?? null, 'Y-m');
    $item->waiting = ($item->delivery ?? '') === 'Menunggu diambil';
    return $item;
  });
  $waiting = $all->where('waiting', true)->count();
  $months = $all->filter(fn($item) => !empty($item->issued_at))
    ->mapWithKeys(fn($item) => [$item->month => BaakUi::date($item->issued_at, 'F Y')])->sortKeysDesc();

  $tab = $hasDelivery && in_array(request('serah'), ['menunggu', 'selesai'], true) ? request('serah') : '';
  $tabs = $hasDelivery
    ? ['' => "Semua ({$all->count()})", 'menunggu' => "Menunggu diambil ({$waiting})", 'selesai' => 'Sudah diserahkan (' . ($all->count() - $waiting) . ')']
    : ['' => "Semua ({$all->count()})"];

  $term = is_string(request('q')) ? request('q') : '';
  $month = is_string(request('bulan')) ? request('bulan') : '';
  $visible = BaakUi::search($all, $term, ['number', 'applicant_name', 'title']);
  $visible = $tab === '' ? $visible : $visible->where('waiting', $tab === 'menunggu');
  $visible = $month === '' ? $visible : $visible->where('month', $month);
  $rows = BaakUi::paginate($visible->values(), 6);
@endphp

<x-baak.heading title="Surat terbit" description="Pantau nomor surat, tanda tangan, dan penyerahan surat kepada mahasiswa" />

<div class="grid grid-cols-3 gap-2.5 sm:gap-4">
  <x-baak.stat compact label="Surat terbit" :value="$stats['issued']" icon="send-success-16" tone="green" />
  <x-baak.stat compact label="Menunggu diambil" :value="$hasDelivery ? $waiting : '—'" icon="clock-amber-16" tone="amber" />
  <x-baak.stat compact label="Sudah diserahkan" :value="$hasDelivery ? $all->count() - $waiting : '—'" icon="check-green-16" tone="soft" />
</div>

<x-baak.card class="overflow-hidden">
  <div class="flex flex-col gap-3.5 px-5 py-3.5">
    <x-baak.section-title title="Daftar surat akademik terbit" description="Nomor surat dan tanggal pengambilan tercatat otomatis, menggantikan catatan di buku besar" />
    <div class="flex flex-wrap items-center justify-between gap-2">
      <nav aria-label="Status penyerahan" class="flex flex-wrap gap-2">
        @foreach($tabs as $value => $label)
          <x-baak.tab :href="BaakUi::url('/letters', ['status' => 'Terbit', 'serah' => $value])" :active="$tab === $value">{{ $label }}</x-baak.tab>
        @endforeach
      </nav>
      <x-baak.filters search="Cari nomor atau nama" :options="$months" option-name="bulan" option-label="Semua bulan" />
    </div>
  </div>

  <x-baak.table min-width="1000px" :columns="['Nomor surat' => 178, 'Jenis surat' => null, 'Pemohon' => 140, 'Tanggal terbit' => 90, 'Tanda tangan' => 90, 'Penyerahan' => 150, 'Tindakan' => 55]"
    :empty="$rows->isEmpty() ? 'Tidak ada surat yang cocok' : null">
    @foreach($rows as $item)
      <tr @class(['bg-baak-row' => $loop->first])>
        <td class="font-semibold text-baak-green">{{ $item->number ?? '—' }}</td>
        <td class="font-semibold text-baak-ink">{{ $item->title }}</td>
        <td>{{ $item->applicant_name }}</td>
        <td>{{ BaakUi::date($item->issued_at ?? null) }}</td>
        <td>{{ $item->signature ?? '—' }}</td>
        <td><x-baak.badge :label="$item->delivery ?? 'Siap diunduh'" /></td>
        <td><x-baak.row-action :href="BaakUi::letterUrl($item->id, 'published')" :about="$item->number">Lihat</x-baak.row-action></td>
      </tr>
    @endforeach
  </x-baak.table>
  <x-baak.pager :rows="$rows" noun="surat terbit" />
</x-baak.card>
