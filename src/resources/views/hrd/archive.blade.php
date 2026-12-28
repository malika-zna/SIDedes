@extends('layouts.hrd', ['breadcrumb' => 'Arsip kepegawaian', 'active' => 'archive'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\Settings;
    use Illuminate\Support\Carbon;

    $soon = now()->addMonths(3);
    $all = collect($letters)->map(function ($item) use ($soon) {
      $data = BaakUi::letter($item);
      $keep = Carbon::parse($item->issued_at, 'UTC')->addYears(Settings::retention());
      return (object) [
        'id' => $item->id, 'number' => $item->number ?? '—', 'title' => $data->title, 'name' => $data->name,
        'identity' => collect([$data->nim, $data->position])->reject(fn($value) => $value === '—')->implode(', '),
        'lecturer' => str_contains(mb_strtolower($data->position), 'dosen'), 'issued' => $item->issued_at, 'year' => BaakUi::date($item->issued_at, 'Y'), 'keep' => $keep, 'expiring' => $keep->lte($soon),
      ];
    });
    $year = is_string(request('tahun')) ? request('tahun') : '';
    $years = $all->pluck('year')->unique()->sortDesc()->mapWithKeys(fn($value) => [$value => $value]);
    $kinds = ['' => 'Semua', 'dosen' => 'Dosen', 'tendik' => 'Tenaga kependidikan'];
    $kind = is_string(request('jenis')) && isset($kinds[request('jenis')]) ? request('jenis') : '';
    $visible = BaakUi::search($all, is_string(request('q')) ? request('q') : '', ['number', 'name', 'identity']);
    $visible = $kind === '' ? $visible : $visible->where('lecturer', $kind === 'dosen');
    $rows = BaakUi::paginate(($year === '' ? $visible : $visible->where('year', $year))->values(), 6);
  @endphp

  <x-baak.heading title="Arsip kepegawaian" description="Cari kembali surat dosen dan tenaga kependidikan yang sudah terbit">
    <x-baak.button :href="BaakUi::isPreview() ? '#' : route('archive.export')" icon="download-green-16">Unduh rekap</x-baak.button>
  </x-baak.heading>

  <div class="grid gap-3.5 sm:grid-cols-3">
    <x-baak.stat label="Surat diarsipkan" :value="$all->count()" icon="box-green-16" tone="soft" />
    <x-baak.stat label="Masa simpan hampir habis" :value="$all->where('expiring', true)->count()" icon="clock-amber-16" tone="amber" />
    <x-baak.stat label="Cadangan data terakhir" :value="BaakUi::date($backup?->at)" icon="shield-success-16" tone="green" />
  </div>

  <x-baak.card class="overflow-hidden">
    <div class="flex flex-col gap-[13px] px-[18px] py-3.5">
      <x-baak.section-title title="Surat tersimpan" :description="'Arsip disimpan selama ' . Settings::retention() . ' tahun sejak tanggal terbit'" />
      <div class="flex flex-wrap items-center justify-between gap-2">
        <nav aria-label="Kelompok pegawai" class="flex flex-wrap gap-2">
          @foreach($kinds as $value => $label)<x-baak.tab :href="BaakUi::url('/archive', ['jenis' => $value])" :active="$kind === $value">{{ $label }}</x-baak.tab>@endforeach
        </nav>
        <x-baak.filters search="Cari nomor, nama, atau ID" width="206px" :options="$years" option-name="tahun" option-label="Semua tahun" />
      </div>
    </div>
    <x-baak.table min-width="980px" :columns="['Nomor surat' => 178, 'Jenis surat' => null, 'Pegawai' => 220, 'Tanggal terbit' => 104, 'Disimpan sampai' => 104, 'Berkas' => 60, 'Tindakan' => 55]"
      :empty="$rows->isEmpty() ? 'Belum ada surat yang diarsipkan' : null">
      @foreach($rows as $item)
        <tr @class(['!h-[66px]', 'bg-baak-row' => $loop->first])>
          <td class="font-semibold text-baak-green">{{ $item->number }}</td>
          <td class="font-semibold text-baak-ink">{{ $item->title }}</td>
          <td>
            <span class="block font-semibold text-baak-ink">{{ $item->name }}</span>
            <span class="mt-0.5 block text-[11px]/[16px]">{{ $item->identity }}</span>
          </td>
          <td>{{ BaakUi::date($item->issued, 'j M Y') }}</td>
          <td>@if($item->expiring)<x-baak.badge :label="BaakUi::date($item->keep, 'M Y')" tone="amber" />@else{{ BaakUi::date($item->keep, 'M Y') }}@endif</td>
          <td>PDF</td>
          <td><x-baak.row-action :href="BaakUi::letterUrl($item->id, 'hrd-published')" :about="$item->number">Buka</x-baak.row-action></td>
        </tr>
      @endforeach
    </x-baak.table>
    <x-baak.pager :rows="$rows" noun="surat" />
  </x-baak.card>
@endsection
