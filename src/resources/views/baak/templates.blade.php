@extends('layouts.baak', ['breadcrumb' => 'Template surat', 'active' => 'templates', 'sampleData' => true])

@section('content')
  @php
    use App\Support\BaakUi;

    $status = request('status') === 'Draf' ? 'Draf' : 'Aktif';
    $term = is_string(request('q')) ? request('q') : '';
    $counts = ['Aktif' => $templates->where('status', 'Aktif')->count(), 'Draf' => $templates->where('status', 'Draf')->count()];
    $visible = BaakUi::search($templates->where('status', $status)->values(), $term, ['name', 'code', 'signer']);
    $rows = BaakUi::paginate($visible, 7);
    $selected = $templates->firstWhere('slug', request('pilih')) ?? $rows->first() ?? $templates->first();
    $openUrl = fn($slug) => BaakUi::url('/templates', [
      'status' => $status === 'Draf' ? 'Draf' : null,
      'q' => $term,
      'page' => $rows->currentPage() > 1 ? $rows->currentPage() : null,
      'pilih' => $slug,
    ]);
    $unavailable = 'Formulir template belum tersedia';
  @endphp

  <x-baak.heading title="Template surat" description="Kelola format surat akademik agar isi dan nomor surat selalu seragam">
    <x-baak.button variant="primary" icon="plus-white-16" :data-unavailable="$unavailable">Tambah template</x-baak.button>
  </x-baak.heading>

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="overflow-hidden">
      <div class="flex flex-col gap-[13px] px-[18px] py-3.5">
        <x-baak.section-title title="Template akademik" description="Pilih template untuk melihat aturan dan isian otomatisnya" />
        <div class="flex flex-wrap items-center justify-between gap-2">
          <nav aria-label="Status template" class="flex flex-wrap gap-2">
            @foreach($counts as $label => $count)
              <x-baak.tab :href="BaakUi::url('/templates', ['status' => $label])" :active="$status === $label">{{ $label }} ({{ $count }})</x-baak.tab>
            @endforeach
          </nav>
          <x-baak.filters search="Cari template" width="120px" />
        </div>
      </div>
      <x-baak.table min-width="760px" :columns="['Nama template' => null, 'Kode nomor' => 84, 'Penanda tangan' => 118, 'Diperbarui' => 74, 'Status' => 56, 'Tindakan' => 55]"
        :empty="$rows->isEmpty() ? 'Tidak ada template yang cocok' : null">
        @foreach($rows as $item)
          <tr @class(['bg-baak-row' => $item->slug === $selected->slug])>
            <td class="font-semibold text-baak-ink">{{ $item->name }}</td>
            <td>{{ $item->code }}</td>
            <td>{{ $item->signer }}</td>
            <td>{{ BaakUi::date($item->updated_at) }}</td>
            <td><x-baak.badge :label="$item->status" /></td>
            <td><x-baak.row-action :href="$openUrl($item->slug)" :about="$item->name">Buka</x-baak.row-action></td>
          </tr>
        @endforeach
      </x-baak.table>
      <x-baak.pager :rows="$rows" noun="template akademik" />
    </x-baak.card>

    <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
      <p class="text-[12px]/[16px] font-semibold text-baak-green">Template terpilih</p>
      <h2 class="text-[17px]/[24px] font-bold">{{ $selected->name }}</h2>
      <dl class="flex flex-col gap-[13px]">
        <x-baak.field label="Format nomor surat">[urut].{{ $selected->code }}/[bulan]/[tahun]</x-baak.field>
        <x-baak.field label="Penanda tangan">{{ $selected->signer_full }}</x-baak.field>
        <div>
          <dt class="text-[12px]/[17px] font-medium text-baak-muted">Terisi otomatis dari profil</dt>
          <dd class="mt-1.5 flex flex-wrap gap-1.5">
            @foreach($selected->fields as $field)<x-baak.badge :label="$field" tone="soft" />@endforeach
          </dd>
        </div>
        <x-baak.field label="Tembusan">{{ $selected->copies }}</x-baak.field>
      </dl>
      <div class="h-px bg-baak-line"></div>
      <div class="flex items-center gap-2.5">
        <span class="shrink-0 rounded-[11px] bg-baak-soft p-[7px]"><x-baak.icon name="clock-green-16" /></span>
        <div>
          <p class="text-[13px]/[18px] font-semibold">Perubahan terakhir</p>
          <p class="mt-0.5 text-[12px]/[17px] text-baak-muted">{{ $selected->editor }}, {{ BaakUi::date($selected->updated_at, 'j F Y') }}</p>
        </div>
      </div>
      <div class="flex flex-wrap gap-2">
        <x-baak.button class="!px-[13px]" onclick="document.getElementById('template-dialog').showModal()">Lihat pratinjau</x-baak.button>
        <x-baak.button class="!px-[13px]" variant="primary" icon="edit-white-16" :data-unavailable="$unavailable">Ubah template</x-baak.button>
      </div>
    </x-baak.card>
  </div>

  <dialog id="template-dialog" aria-label="Pratinjau {{ $selected->name }}" onclick="if (event.target === this) this.close()"
    class="m-auto max-h-[92dvh] w-[min(94vw,480px)] rounded-[28px] bg-[#e6f2ed] p-4 text-baak-ink backdrop:bg-baak-ink/50">
    <x-baak.paper tag="TEMPLATE  /  TIDAK BERLAKU" :heading="$selected->name" reference="[nomor pengajuan]"
      :rows="collect($selected->fields)->mapWithKeys(fn($field) => [$field => '[' . mb_strtolower($field) . ']'])->all()"
      purpose="Surat ini dibuat untuk keperluan [keperluan]." date="[tanggal terbit]" footnote="Contoh template SIDedes. Bukan surat resmi." />
    <form method="dialog" class="mt-3 text-center"><x-baak.button type="submit">Tutup</x-baak.button></form>
  </dialog>
@endsection
