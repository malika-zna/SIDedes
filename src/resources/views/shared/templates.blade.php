{{-- Template surat untuk BAAK dan HRD. Butuh: $kind (akademik|kepegawaian), $manual (label isian pemohon) --}}
@php
  use App\Support\BaakUi;
  use App\Support\LetterTemplate;
  use App\Support\Officials;

  $all = collect($templates)->map(function ($item) {
    $item->signer_label = Officials::LABELS[$item->signer][0];
    return $item;
  })->values();
  $status = request('status') === 'Draf' ? 'Draf' : 'Aktif';
  $term = is_string(request('q')) ? request('q') : '';
  $visible = BaakUi::search($all->where('status', $status)->values(), $term, ['name', 'number_code', 'signer_label']);
  $rows = BaakUi::paginate($visible, 7);
  $selected = $all->firstWhere('code', request('pilih')) ?? $rows->first() ?? $all->first();
  $openUrl = fn($code) => BaakUi::url('/templates', [
    'status' => $status === 'Draf' ? 'Draf' : null, 'q' => $term, 'page' => $rows->currentPage() > 1 ? $rows->currentPage() : null, 'pilih' => $code,
  ]);
@endphp

<x-baak.heading title="Template surat" :description="'Kelola format surat ' . $kind . ' agar isi dan nomor surat selalu seragam'">
  <x-baak.button :href="BaakUi::url('/templates/create')" variant="primary" icon="plus-white-16">Tambah template</x-baak.button>
</x-baak.heading>

<div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
  <x-baak.card class="overflow-hidden">
    <div class="flex flex-col gap-[13px] px-[18px] py-3.5">
      <x-baak.section-title :title="'Template ' . $kind" description="Pilih template untuk melihat aturan dan isian otomatisnya" />
      <div class="flex flex-wrap items-center justify-between gap-2">
        <nav aria-label="Status template" class="flex flex-wrap gap-2">
          @foreach(['Aktif', 'Draf'] as $label)
            <x-baak.tab :href="BaakUi::url('/templates', ['status' => $label])" :active="$status === $label">{{ $label }} ({{ $all->where('status', $label)->count() }})</x-baak.tab>
          @endforeach
        </nav>
        <x-baak.filters search="Cari template" width="120px" />
      </div>
    </div>
    <x-baak.table min-width="760px" :columns="['Nama template' => null, 'Kode nomor' => 84, 'Penanda tangan' => 118, 'Diperbarui' => 74, 'Status' => 56, 'Tindakan' => 55]"
      :empty="$rows->isEmpty() ? ($term !== '' ? 'Tidak ada template yang cocok' : ($status === 'Draf' ? 'Belum ada template draf' : 'Belum ada template aktif')) : null">
      @foreach($rows as $item)
        <tr @class(['bg-baak-row' => $item->code === $selected?->code])>
          <td class="font-semibold text-baak-ink">{{ $item->name }}</td>
          <td>{{ $item->number_code }}</td>
          <td>{{ $item->signer_label }}</td>
          <td>{{ $item->updated_at ? BaakUi::date($item->updated_at) : '—' }}</td>
          <td><x-baak.badge :label="$item->status" /></td>
          <td><x-baak.row-action :href="$openUrl($item->code)" :about="$item->name">Buka</x-baak.row-action></td>
        </tr>
      @endforeach
    </x-baak.table>
    <x-baak.pager :rows="$rows" :noun="'template ' . $kind" />
  </x-baak.card>

  @if($selected)
    <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
      <p class="text-[12px]/[16px] font-semibold text-baak-green">Template terpilih</p>
      <h2 class="text-[17px]/[24px] font-bold">{{ $selected->name }}</h2>
      <dl class="flex flex-col gap-[13px]">
        <x-baak.field label="Format nomor surat">{{ LetterTemplate::numberFormat($selected->code) }}</x-baak.field>
        <x-baak.field label="Penanda tangan">{{ LetterTemplate::signerRole($selected->code) }}</x-baak.field>
        <div>
          <dt class="text-[12px]/[17px] font-medium text-baak-muted">Terisi otomatis dari profil</dt>
          <dd class="mt-1.5 flex flex-wrap gap-1.5">@foreach(LetterTemplate::autoFields($selected->code) as $field)<x-baak.badge :label="$field" tone="soft" />@endforeach</dd>
        </div>
        <x-baak.field label="Diisi pemohon">{{ LetterTemplate::manualFields($selected->code) }}</x-baak.field>
        <x-baak.field label="Tembusan">{{ implode(', ', LetterTemplate::copies($selected->code)) ?: 'Tidak ada' }}</x-baak.field>
      </dl>
      <div class="h-px bg-baak-line"></div>
      <x-baak.tip icon="clock-green-16" title="Perubahan terakhir">{{ $selected->updated_by }}{{ $selected->updated_at ? ', ' . BaakUi::date($selected->updated_at, 'j F Y') : '' }}</x-baak.tip>
      <div class="flex flex-wrap gap-2">
        <x-baak.button class="!px-[13px]" onclick="document.getElementById('template-dialog').showModal()">Lihat pratinjau</x-baak.button>
        <x-baak.button class="!px-[13px]" variant="primary" icon="edit-white-16" :href="BaakUi::url('/templates/' . $selected->code . '/edit')">Ubah template</x-baak.button>
      </div>
    </x-baak.card>
  @endif
</div>

@if($selected)
  <dialog id="template-dialog" aria-label="Pratinjau {{ $selected->name }}" onclick="if (event.target === this) this.close()"
    class="m-auto max-h-[92dvh] w-[min(94vw,500px)] rounded-[28px] bg-[#e6f2ed] p-4 text-baak-ink backdrop:bg-baak-ink/50">
    <x-baak.surat tag="TEMPLATE  /  TIDAK BERLAKU" number="[dibuat otomatis]" date="[tanggal terbit]"
      :doc="LetterTemplate::document((object) ['category' => $selected->code, 'recipient' => null])" :unit="$kind === 'kepegawaian' ? 'Bagian Sumber Daya Manusia (HRD)' : null" />
    <form method="dialog" class="mt-3 text-center"><x-baak.button type="submit">Tutup</x-baak.button></form>
  </dialog>
@endif
