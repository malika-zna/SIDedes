{{-- Daftar surat terbit untuk BAAK dan HRD. Butuh: $person (mahasiswa|pegawai), $kind (akademik|kepegawaian), $detail (akhiran alamat rincian) --}}
@php
  use App\Support\BaakUi;

  $all = collect($letters)->map(function ($item) {
    $item->month = BaakUi::date($item->issued_at ?? null, 'Y-m');
    $item->waiting = ($item->delivery ?? '') === 'Menunggu diambil';
    return $item;
  });
  $waiting = $all->where('waiting', true)->count();
  $delivered = $all->count() - $waiting;
  $months = $all->filter(fn($item) => !empty($item->issued_at))
    ->mapWithKeys(fn($item) => [$item->month => BaakUi::date($item->issued_at, 'F Y')])->sortKeysDesc();

  $tab = in_array(request('serah'), ['menunggu', 'selesai'], true) ? request('serah') : '';
  $tabs = ['' => "Semua ({$all->count()})", 'menunggu' => "Menunggu diambil ({$waiting})", 'selesai' => "Sudah diserahkan ({$delivered})"];
  $term = is_string(request('q')) ? request('q') : '';
  $month = is_string(request('bulan')) ? request('bulan') : '';
  $visible = BaakUi::search($all, $term, ['number', 'applicant_name', 'title']);
  $visible = $tab === '' ? $visible : $visible->where('waiting', $tab === 'menunggu');
  $visible = $month === '' ? $visible : $visible->where('month', $month);
  $rows = BaakUi::paginate($visible->values(), 6);
@endphp

<x-baak.heading title="Surat terbit" :description="'Pantau nomor surat, tanda tangan, dan penyerahan surat kepada ' . $person" />

<div class="grid gap-3.5 sm:grid-cols-3">
  <x-baak.stat label="Surat terbit" :value="$stats['issued']" icon="send-success-16" tone="green" />
  <x-baak.stat label="Menunggu diambil" :value="$waiting" icon="clock-amber-16" tone="amber" />
  <x-baak.stat label="Sudah diserahkan" :value="$delivered" icon="check-green-16" tone="soft" />
</div>

<x-baak.card class="overflow-hidden">
  <div class="flex flex-col gap-[13px] px-[18px] py-3.5">
    <x-baak.section-title :title="'Daftar surat ' . $kind . ' terbit'" description="Nomor surat dan tanggal pengambilan tercatat otomatis untuk setiap surat" />
    <div class="flex flex-wrap items-center justify-between gap-2">
      <nav aria-label="Status penyerahan" class="flex flex-wrap gap-2">
        @foreach($tabs as $value => $label)
          <x-baak.tab :href="BaakUi::url('/letters', ['status' => 'Terbit', 'serah' => $value])" :active="$tab === $value">{{ $label }}</x-baak.tab>
        @endforeach
      </nav>
      <x-baak.filters search="Cari nomor atau nama" :options="$months" option-name="bulan" option-label="Semua bulan" />
    </div>
  </div>

  <x-baak.table min-width="1000px" :columns="['Nomor surat' => 178, 'Jenis surat' => null, 'Pemohon' => 160, 'Tanggal terbit' => 90, 'Tanda tangan' => 90, 'Penyerahan' => 140, 'Tindakan' => 55]"
    :empty="$rows->isEmpty() ? 'Tidak ada surat yang cocok' : null">
    @foreach($rows as $item)
      <tr @class(['bg-baak-row' => $loop->first])>
        <td class="font-semibold text-baak-green">{{ $item->number ?? '—' }}</td>
        <td class="font-semibold text-baak-ink">{{ $item->title }}</td>
        <td class="truncate">{{ $item->applicant_name }}</td>
        <td>{{ BaakUi::date($item->issued_at ?? null) }}</td>
        <td>{{ $item->signature ?? '—' }}</td>
        <td><x-baak.badge :label="$item->delivery ?? 'Siap diunduh'" /></td>
        <td><x-baak.row-action :href="BaakUi::letterUrl($item->id, $detail)" :about="$item->number">Lihat</x-baak.row-action></td>
      </tr>
    @endforeach
  </x-baak.table>
  <x-baak.pager :rows="$rows" noun="surat terbit" />
</x-baak.card>
