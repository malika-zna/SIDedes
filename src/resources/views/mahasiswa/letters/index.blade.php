@extends('layouts.mahasiswa', ['breadcrumb' => 'Pengajuan saya', 'active' => 'letters'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\MahasiswaUi;

    $isPreview = BaakUi::isPreview();
    $all = collect($letters)->map(function ($item) {
      $data = BaakUi::letter($item);
      $data->created_at = $item->created_at;

      return $data;
    })->values();
    $groups = [
      '' => ['Semua', $all],
      'proses' => ['Dalam proses', $all->whereIn('status', ['Menunggu', 'Diverifikasi'])],
      'revisi' => ['Perlu revisi', $all->where('status', 'Perlu revisi')],
      'terbit' => ['Terbit', $all->where('status', 'Terbit')],
    ];
    $tab = is_string(request('tab')) && isset($groups[request('tab')]) ? request('tab') : '';
    $visible = BaakUi::search($groups[$tab][1]->values(), is_string(request('q')) ? request('q') : '', ['ref', 'title']);
    $rows = BaakUi::paginate(request('urut') === 'lama' ? $visible->reverse()->values() : $visible, 10);
    $revisions = $groups['revisi'][1];
  @endphp

  <x-baak.heading title="Pengajuan saya" description="Pantau semua pengajuan surat dan lihat apa yang perlu Anda lakukan">
    <x-baak.button :href="MahasiswaUi::url('/letters/create')" variant="primary" icon="plus-white-16">Ajukan surat</x-baak.button>
  </x-baak.heading>

  @if($revisions->isNotEmpty())
    <section class="flex flex-wrap items-center gap-3 rounded-[22px] bg-[#fde8e4] px-4 py-3">
      <span class="shrink-0 rounded-[11px] bg-white p-[7px]"><x-baak.icon name="edit-red-16" /></span>
      <div class="min-w-0 flex-1 basis-52">
        <h2 class="text-[14px]/[19px] font-semibold">{{ $revisions->count() }} pengajuan perlu diperbaiki</h2>
        <p class="mt-[3px] text-[13px]/[18px] text-baak-muted">BAAK meminta perbaikan pada {{ $revisions->first()->title }}, {{ $revisions->first()->ref }}</p>
      </div>
      <x-baak.button :href="MahasiswaUi::letterUrl($revisions->first()->id)" icon="arrow-green-16">Perbaiki pengajuan</x-baak.button>
    </section>
  @endif

  <x-baak.card class="overflow-hidden">
    <div class="flex flex-col gap-[13px] px-[18px] py-3.5">
      <x-baak.section-title title="Riwayat pengajuan" description="Pilih pengajuan untuk melihat tahapan prosesnya" />
      <div class="flex flex-wrap items-center justify-between gap-2">
        <nav aria-label="Status pengajuan" class="flex flex-wrap gap-2">
          @foreach($groups as $value => [$label, $items])
            <x-baak.tab :href="MahasiswaUi::url('/letters', ['tab' => $value])" :active="$tab === $value">{{ $label }} ({{ $items->count() }})</x-baak.tab>
          @endforeach
        </nav>
        <x-baak.filters search="Cari nomor atau jenis surat" width="205px" :options="['lama' => 'Terlama lebih dulu']" option-name="urut" option-label="Terbaru lebih dulu" />
      </div>
    </div>

    <x-baak.table min-width="960px" :columns="['No. pengajuan' => 130, 'Jenis surat' => 230, 'Keperluan' => null, 'Tanggal diajukan' => 110, 'Status' => 100, 'Tindakan' => 84]"
      :empty="$rows->isEmpty() ? ($all->isEmpty() ? 'Belum ada pengajuan. Mulai dari tombol Ajukan surat.' : 'Tidak ada pengajuan yang cocok') : null">
      @foreach($rows as $item)
        <tr @class(['bg-baak-row' => $loop->first])>
          <td class="font-semibold"><a href="{{ MahasiswaUi::letterUrl($item->id) }}" class="text-baak-green hover:underline">{{ $item->ref }}</a></td>
          <td class="font-semibold text-baak-ink">{{ $item->title }}</td>
          <td>{{ $item->purpose }}</td>
          <td>{{ BaakUi::date($item->created_at) }}</td>
          <td><x-baak.badge :label="$item->status" /></td>
          <td>
            @if($item->status === 'Terbit')
              <x-mahasiswa.download :id="$item->id" :about="$item->ref" />
            @elseif(in_array($item->status, ['Perlu revisi', 'Draft'], true))
              <x-baak.row-action :href="MahasiswaUi::letterUrl($item->id, 'edit')" :about="$item->ref">{{ $item->status === 'Draft' ? 'Lengkapi' : 'Perbaiki' }}</x-baak.row-action>
            @else
              <x-baak.row-action :href="MahasiswaUi::letterUrl($item->id)" :about="$item->ref">Lihat status</x-baak.row-action>
            @endif
          </td>
        </tr>
      @endforeach
    </x-baak.table>
    <x-baak.pager :rows="$rows" noun="pengajuan" />
  </x-baak.card>

  <div class="grid gap-3.5 lg:grid-cols-2">
    <x-baak.card class="flex items-center gap-2.5 px-[18px] py-3.5">
      <span class="shrink-0 self-start rounded-[11px] bg-baak-soft p-[7px]"><x-baak.icon name="bell-green-16" /></span>
      <div class="min-w-0 flex-1">
        <h2 class="text-[13px]/[18px] font-semibold">Kabar lewat WhatsApp</h2>
        <p class="mt-0.5 text-[12px]/[17px] text-baak-muted">{{ $isPreview ? 'Anda dikabari setiap status surat berubah' : 'Belum tersedia. Pantau status surat di halaman ini' }}</p>
      </div>
      @if($isPreview)
        <button type="button" data-unavailable="Kabar lewat WhatsApp belum tersedia" aria-label="Kabar lewat WhatsApp" class="cursor-pointer"><x-baak.icon name="toggle-on" /></button>
      @endif
    </x-baak.card>
    <x-baak.card class="flex items-start gap-2.5 px-[18px] py-3.5">
      <span class="shrink-0 rounded-[11px] bg-[#fff2d6] p-[7px]"><x-baak.icon name="clock-amber-16" /></span>
      <div class="min-w-0">
        <h2 class="text-[13px]/[18px] font-semibold">Biasanya selesai dalam 1–2 hari kerja</h2>
        <p class="mt-0.5 text-[12px]/[17px] text-baak-muted">Bisa lebih lama jika penanda tangan sedang tidak di tempat</p>
      </div>
    </x-baak.card>
  </div>
@endsection
