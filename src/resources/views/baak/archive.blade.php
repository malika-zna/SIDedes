@extends('layouts.baak', ['breadcrumb' => 'Arsip akademik', 'active' => 'archive'])

@section('content')
  @php
    use App\Support\BaakSampleData;
    use App\Support\BaakUi;
    use App\Support\Settings;
    use Illuminate\Support\Carbon;

    $isPreview = BaakUi::isPreview();
    $soon = ($isPreview ? BaakSampleData::today() : now())->copy()->addMonths(3);

    $all = collect($letters)->filter(fn($item) => !empty($item->issued_at))->map(function ($item) use ($soon) {
      $data = BaakUi::letter($item);
      $issued = $item->issued_at instanceof Carbon ? $item->issued_at->copy() : Carbon::parse($item->issued_at, 'UTC');
      $keepUntil = $issued->copy()->addYears(Settings::retention());

      return (object) [
        'id' => $item->id,
        'number' => $item->number ?? '—',
        'title' => $data->title,
        'name' => $data->name,
        'identity' => $item->identity ?? $data->nim,
        'track' => $item->track ?? null,
        'alumni' => $item->alumni ?? $item->category === 'SKA',
        'issued' => $issued,
        'year' => BaakUi::date($issued, 'Y'),
        'keep_until' => $keepUntil,
        'expiring' => $keepUntil->lte($soon),
        'file' => $item->file_type ?? 'PDF',
      ];
    })->values();

    $kinds = ['' => 'Semua', 'aktif' => 'Mahasiswa aktif', 'alumni' => 'Alumni'];
    $kind = is_string(request('jenis')) && isset($kinds[request('jenis')]) ? request('jenis') : '';
    $year = is_string(request('tahun')) ? request('tahun') : '';
    $years = $all->pluck('year')->unique()->sortDesc()->mapWithKeys(fn($value) => [$value => $value]);

    $visible = BaakUi::search($all, is_string(request('q')) ? request('q') : '', ['number', 'name', 'identity']);
    $visible = $kind === '' ? $visible : $visible->where('alumni', $kind === 'alumni');
    $visible = $year === '' ? $visible : $visible->where('year', $year);
    $rows = BaakUi::paginate($visible->values(), 5);
  @endphp

  <x-baak.heading title="Arsip akademik" description="Cari kembali surat mahasiswa dan alumni tanpa membuka arsip fisik">
    <x-baak.button :href="$isPreview ? '#' : route('archive.export')" icon="download-green-16">Unduh rekap</x-baak.button>
  </x-baak.heading>

  <div class="grid gap-3.5 sm:grid-cols-3">
    <x-baak.stat label="Surat diarsipkan" :value="$all->count()" icon="box-green-16" tone="soft" />
    <x-baak.stat label="Masa simpan hampir habis" :value="$all->where('expiring', true)->count()" icon="clock-amber-16" tone="amber" />
    <x-baak.stat label="Cadangan data terakhir" :value="BaakUi::date($isPreview ? BaakSampleData::today() : $backup?->at)" icon="shield-success-16" tone="green" />
  </div>

  <x-baak.card class="overflow-hidden">
    <div class="flex flex-col gap-[13px] px-[18px] py-3.5">
      <x-baak.section-title title="Surat tersimpan" :description="'Arsip disimpan selama ' . Settings::retention() . ' tahun sejak tanggal terbit'" />
      <div class="flex flex-wrap items-center justify-between gap-2">
        <nav aria-label="Jenis pemohon" class="flex flex-wrap gap-2">
          @foreach($kinds as $value => $label)
            <x-baak.tab :href="BaakUi::url('/archive', ['jenis' => $value])" :active="$kind === $value">{{ $label }}</x-baak.tab>
          @endforeach
        </nav>
        <x-baak.filters search="Cari nomor, nama, atau NIM" width="206px" :options="$years" option-name="tahun" option-label="Semua tahun" />
      </div>
    </div>

    <x-baak.table min-width="1040px" :columns="['Nomor surat' => 178, 'Jenis surat' => null, 'Pemohon' => 190, 'Tanggal terbit' => 104, 'Disimpan sampai' => 104, 'Berkas' => 92, 'Tindakan' => 55]"
      :empty="$rows->isEmpty() ? 'Tidak ada arsip yang cocok' : null">
      @foreach($rows as $item)
        <tr @class(['!h-[66px]', 'bg-baak-row' => $loop->first])>
          <td class="font-semibold text-baak-green">{{ $item->number }}</td>
          <td class="font-semibold text-baak-ink">{{ $item->title }}</td>
          <td>
            <span class="block font-semibold text-baak-ink">{{ $item->name }}</span>
            <span class="mt-0.5 block text-[11px]/[16px]">{{ $item->identity }}{{ $item->track ? ", {$item->track}" : '' }}</span>
          </td>
          <td>{{ BaakUi::date($item->issued, 'j M Y') }}</td>
          <td>
            @if($item->expiring)
              <x-baak.badge :label="BaakUi::date($item->keep_until, 'M Y')" tone="amber" />
            @else
              {{ BaakUi::date($item->keep_until, 'M Y') }}
            @endif
          </td>
          <td>{{ $item->file }}</td>
          <td><x-baak.row-action :href="BaakUi::letterUrl($item->id, 'published')" :about="$item->number">Buka</x-baak.row-action></td>
        </tr>
      @endforeach
    </x-baak.table>
    <x-baak.pager :rows="$rows" noun="surat" />
  </x-baak.card>
@endsection
