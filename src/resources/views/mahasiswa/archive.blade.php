@extends('layouts.mahasiswa', ['breadcrumb' => 'Arsip surat', 'active' => 'archive'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\MahasiswaUi;
    use Illuminate\Support\Carbon;
    use Illuminate\View\ComponentAttributeBag;

    $all = collect($letters)->map(function ($item) {
      $data = BaakUi::letter($item);
      $issued = ($item->issued_at instanceof Carbon ? $item->issued_at->copy() : Carbon::parse($item->issued_at, 'UTC'))->timezone('Asia/Jakarta');
      $year = $issued->month >= 8 ? $issued->year : $issued->year - 1;
      $odd = $issued->month >= 8 || $issued->month === 1;

      return (object) [
        'id' => $item->id,
        'ref' => $data->ref,
        'category' => $item->category,
        'number' => $item->number ?? '—',
        'title' => $data->title,
        'purpose' => $data->purpose,
        'recipient' => $data->recipient,
        'signer' => $item->details_data['waket3_position'] ?? $item->details_data['waket3_name'] ?? $item->details_data['kaprodi_name'] ?? null,
        'issued' => $issued,
        'semester' => 'Semester ' . ($odd ? 'Ganjil' : 'Genap') . " {$year}/" . ($year + 1),
        'valid_for' => $item->valid_for ?? null,
        'signature' => $item->signature ?? null,
      ];
    })->sortByDesc('issued')->values();

    // Masa berlaku dan jenis tanda tangan belum ada di database, jadi kolomnya hanya tampil bila datanya ada.
    $hasExtra = $all->contains(fn($item) => $item->valid_for || $item->signature);
    $columns = ['Nomor surat' => 178, 'Jenis surat' => null, 'Tanggal terbit' => 110]
      + ($hasExtra ? ['Berlaku' => 200, 'Tanda tangan' => 96] : ['Semester' => 200])
      + ['Tindakan' => 66];

    $kinds = $all->groupBy('category');
    $kind = is_string(request('jenis')) && $kinds->has(request('jenis')) ? request('jenis') : '';
    $semesters = $all->pluck('semester')->unique()->mapWithKeys(fn($value) => [$value => $value]);
    $semester = is_string(request('semester')) ? request('semester') : '';

    $visible = BaakUi::search($all, is_string(request('q')) ? request('q') : '', ['number', 'title', 'ref']);
    $visible = $kind === '' ? $visible : $visible->where('category', $kind);
    $visible = $semester === '' ? $visible : $visible->where('semester', $semester);
    $rows = BaakUi::paginate($visible->values(), 5);
    $selected = $rows->firstWhere('id', request('surat')) ?? $rows->first();
    $selectUrl = fn($id) => request()->fullUrlWithQuery(['surat' => $id]) . '#rincian';
  @endphp

  <x-baak.heading title="Arsip surat" description="Unduh kembali surat yang sudah terbit kapan saja" />

  <x-baak.card class="overflow-hidden">
    <div class="flex flex-col gap-[13px] px-[18px] py-3.5">
      <x-baak.section-title title="Surat Anda" description="Surat yang sudah terbit tersimpan otomatis di sini" />
      <div class="flex flex-wrap items-center justify-between gap-2">
        <nav aria-label="Jenis surat" class="flex flex-wrap gap-2">
          <x-baak.tab :href="MahasiswaUi::url('/archive')" :active="$kind === ''">Semua ({{ $all->count() }})</x-baak.tab>
          @foreach($kinds as $code => $items)
            <x-baak.tab :href="MahasiswaUi::url('/archive', ['jenis' => $code])" :active="$kind === $code">{{ $items->first()->title }} ({{ $items->count() }})</x-baak.tab>
          @endforeach
        </nav>
        <x-baak.filters search="Cari nomor atau jenis surat" width="205px" :options="$semesters" option-name="semester" option-label="Semua semester" />
      </div>
    </div>

    <x-baak.table min-width="960px" :columns="$columns"
      :empty="$rows->isEmpty() ? ($all->isEmpty() ? 'Belum ada surat yang terbit' : 'Tidak ada surat yang cocok') : null">
      @foreach($rows as $item)
        <tr @class(['!h-[66px]', 'bg-baak-row' => $item === $selected])>
          <td class="font-semibold"><a href="{{ $selectUrl($item->id) }}" @if($item === $selected) aria-current="true" @endif class="text-baak-green hover:underline">{{ $item->number }}</a></td>
          <td>
            <span class="block font-semibold text-baak-ink">{{ $item->title }}</span>
            <span class="mt-0.5 block text-[11px]/[16px]">{{ $item->purpose }}</span>
          </td>
          <td>{{ BaakUi::date($item->issued, 'j M Y') }}</td>
          @if($hasExtra)
            <td>{{ $item->valid_for ?? '—' }}</td>
            <td>{{ $item->signature ?? '—' }}</td>
          @else
            <td>{{ $item->semester }}</td>
          @endif
          <td><x-mahasiswa.download :id="$item->id" :about="$item->number" /></td>
        </tr>
      @endforeach
    </x-baak.table>
    <x-baak.pager :rows="$rows" noun="surat" />
  </x-baak.card>

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    @if($selected)
      <x-baak.card id="rincian" class="flex scroll-mt-4 flex-col gap-[15px] px-[19px] py-[17px]">
        <p class="text-[12px]/[16px] font-semibold text-baak-green">Rincian surat terpilih</p>
        <h2 class="text-[17px]/[24px] font-bold">{{ $selected->title }}</h2>
        <dl class="grid gap-x-4 gap-y-[15px] sm:grid-cols-2">
          <x-baak.field label="No. pengajuan">{{ $selected->ref }}</x-baak.field>
          <x-baak.field label="Keperluan">{{ $selected->purpose }}</x-baak.field>
          @if($selected->recipient !== '—')<x-baak.field label="Ditujukan kepada">{{ $selected->recipient }}</x-baak.field>@endif
          @if($selected->signer)<x-baak.field label="Penanda tangan">{{ $selected->signer }}</x-baak.field>@endif
        </dl>
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button :href="MahasiswaUi::url('/letters/create', ['dari' => $selected->id])" icon="plus-green-16">Ajukan lagi dengan data ini</x-baak.button>
          <div class="flex flex-wrap gap-2">
            <x-baak.button :href="MahasiswaUi::letterUrl($selected->id, 'preview')" icon="chevron-green-16">Lihat surat</x-baak.button>
            <x-baak.button variant="primary" icon="download-white-16" :attributes="new ComponentAttributeBag(MahasiswaUi::download($selected->id))">Unduh PDF</x-baak.button>
          </div>
        </div>
      </x-baak.card>
    @endif

    <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
      <p class="text-[12px]/[16px] font-semibold text-baak-green">Surat asli</p>
      <h2 class="text-[17px]/[24px] font-bold">Butuh tanda tangan basah?</h2>
      <x-mahasiswa.tip icon="bell-green-16" title="Hubungi BAAK lebih dulu">Tanyakan kapan surat asli siap diambil</x-mahasiswa.tip>
      <x-mahasiswa.tip icon="inbox-soft-16" title="Ambil di loket BAAK">Tanggal pengambilan dicatat petugas</x-mahasiswa.tip>
      <x-mahasiswa.tip icon="calendar-amber-16" tone="amber" title="Perhatikan masa berlaku">Surat Aktif Kuliah berlaku 1 semester</x-mahasiswa.tip>
    </x-baak.card>
  </div>
@endsection
