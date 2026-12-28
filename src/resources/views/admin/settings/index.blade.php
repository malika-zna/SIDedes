@extends('layouts.admin', ['breadcrumb' => 'Konfigurasi surat', 'active' => 'settings'])

@section('content')
  @php
    use App\Support\BaakUi;
    use App\Support\LetterTemplate;
    use App\Support\Officials;

    $isPreview = BaakUi::isPreview();
    $book = request('buku') === 'HRD' ? 'HRD' : 'AKD';
    $all = collect($templates);
    $books = ['AKD' => 'Akademik', 'HRD' => 'Kepegawaian'];
    $rows = BaakUi::paginate(BaakUi::search($all->where('book', $book)->values(), is_string(request('q')) ? request('q') : '', ['name', 'number_code']), 6);
    $example = now('Asia/Jakarta')->startOfYear()->addYear();
    $field = 'mt-1 w-[92px] rounded-[13px] border bg-white px-2.5 py-1.5 text-[14px]/[20px] font-semibold';
    $locks = [['Kunci nomor saat surat terbit', 'Nomor tidak bisa diubah setelah terbit'], ['Cegah nomor ganda', 'Nomor yang sudah dipakai ditolak']];
  @endphp

  <x-baak.heading title="Konfigurasi surat" description="Atur penomoran, penanda tangan, dan penyimpanan untuk semua jenis surat">
    <x-baak.button type="submit" form="settings-form" variant="primary" icon="shield-white-16">Simpan perubahan</x-baak.button>
  </x-baak.heading>

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="overflow-hidden">
      <div class="flex flex-col gap-[13px] px-[18px] py-3.5">
        <x-baak.section-title title="Aturan per jenis surat" description="Aturan ini dipakai BAAK dan HRD saat menerbitkan surat" />
        <div class="flex flex-wrap items-center justify-between gap-2">
          <nav aria-label="Kelompok surat" class="flex flex-wrap gap-2">
            @foreach($books as $value => $label)
              <x-baak.tab :href="BaakUi::url('/settings', ['buku' => $value])" :active="$book === $value">{{ $label }} ({{ $all->where('book', $value)->count() }})</x-baak.tab>
            @endforeach
          </nav>
          <x-baak.filters search="Cari jenis surat" width="130px" />
        </div>
      </div>
      <x-baak.table min-width="800px" :columns="['Jenis surat' => null, 'Contoh nomor' => 146, 'Penanda tangan' => 114, 'Tanda tangan' => 118, 'Status' => 54, 'Tindakan' => 50]"
        :empty="$rows->isEmpty() ? 'Tidak ada jenis surat yang cocok' : null">
        @foreach($rows as $item)
          <tr @class(['bg-baak-row' => $loop->first])>
            <td class="font-semibold text-baak-ink">{{ $item->name }}</td>
            <td>{{ LetterTemplate::number($item->code, 1, $example) }}</td>
            <td>{{ Officials::LABELS[$item->signer][0] }}</td>
            <td>{{ LetterTemplate::SIGNATURES[$item->signature] }}</td>
            <td><x-baak.badge :label="$item->status" /></td>
            <td><x-baak.row-action :href="BaakUi::url('/settings/types/' . $item->code)" :about="$item->name">Ubah</x-baak.row-action></td>
          </tr>
        @endforeach
      </x-baak.table>
      <x-baak.pager :rows="$rows" :noun="'jenis surat ' . mb_strtolower($books[$book])" />
    </x-baak.card>

    <x-baak.card class="px-[19px] py-[17px]">
      <form id="settings-form" method="POST" action="{{ $isPreview ? '#' : route('admin.settings.save') }}" @if($isPreview) data-preview-form @endif class="flex flex-col gap-[13px]">
        @csrf
        <p class="text-[12px]/[16px] font-semibold text-baak-green">Penomoran surat</p>
        <h2 class="text-[17px]/[24px] font-bold">Nomor urut otomatis</h2>
        @foreach(['AKD' => 'akademik', 'HRD' => 'kepegawaian'] as $key => $label)
          <div>
            <label for="next-{{ $key }}" class="text-[12px]/[17px] font-medium text-baak-muted">Nomor {{ $label }} berikutnya</label>
            <input id="next-{{ $key }}" type="number" name="next[{{ $key }}]" min="{{ $next[$key] }}" max="9999" required value="{{ old("next.{$key}", sprintf('%03d', $next[$key])) }}"
              class="block {{ $field }} {{ $errors->has("next.{$key}") ? 'border-[#c2513f]' : 'border-[#e0e2e6]' }}" />
            @error("next.{$key}")<p class="mt-1 text-[12px]/[17px] font-medium text-[#9a3b2e]">{{ $message }}</p>@enderror
          </div>
        @endforeach
        <dl><x-baak.field label="Urutan dimulai ulang">Setiap 1 Januari</x-baak.field></dl>
        <p class="text-[12px]/[17px] text-baak-muted">Isi nomor berikutnya jika melanjutkan buku agenda yang sudah berjalan</p>
        <div class="h-px bg-baak-line"></div>
        @foreach($locks as [$title, $text])
          <div class="flex items-center justify-between gap-3" title="Selalu aktif">
            <div><p class="text-[13px]/[18px] font-semibold">{{ $title }}</p><p class="mt-0.5 text-[12px]/[17px] text-baak-muted">{{ $text }}</p></div>
            <x-baak.icon name="toggle-on" /><span class="sr-only">Selalu aktif</span>
          </div>
        @endforeach
        <label class="flex cursor-pointer items-center justify-between gap-3">
          <span><span class="block text-[13px]/[18px] font-semibold">Tandai nomor yang terlompat</span><span class="mt-0.5 block text-[12px]/[17px] text-baak-muted">Muncul di Log aktivitas</span></span>
          <input type="checkbox" name="mark_gaps" value="1" role="switch" @checked($errors->any() ? old('mark_gaps') : $markGaps) class="peer sr-only" />
          <span aria-hidden="true" class="relative h-[22px] w-[38px] shrink-0 rounded-full bg-[#c5d3cd] transition peer-checked:bg-baak-green peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-baak-green after:absolute after:top-[3px] after:left-[3px] after:size-4 after:rounded-full after:bg-white after:transition peer-checked:after:translate-x-4"></span>
        </label>
      </form>
    </x-baak.card>
  </div>

  <div class="grid gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
    <x-baak.card class="flex flex-col gap-[7px] px-[19px] py-[17px]">
      <div class="flex items-center justify-between gap-2">
        <span class="text-[13px]/[18px] font-semibold text-baak-muted">Penanda tangan pengganti</span>
        <span class="shrink-0 rounded-[11px] bg-baak-soft p-[7px]"><x-baak.icon name="users-green-16" /></span>
      </div>
      <strong class="text-[22px]/[30px] font-bold">{{ $substitutes > 0 ? 'Aktif' : 'Tidak aktif' }}</strong>
      <p class="text-[12px]/[17px] text-baak-muted">Dipakai saat pejabat sedang cuti</p>
      <a href="{{ BaakUi::url('/settings/officials') }}" class="text-[12px]/[17px] font-semibold text-baak-green hover:underline">Atur penanda tangan</a>
    </x-baak.card>
    <x-baak.card class="flex flex-col gap-[7px] px-[19px] py-[17px]">
      <div class="flex items-center justify-between gap-2">
        <label for="retention" class="text-[13px]/[18px] font-semibold text-baak-muted">Masa simpan arsip</label>
        <span class="shrink-0 rounded-[11px] bg-[#e1f1fd] p-[7px]"><x-baak.icon name="box-blue-16" /></span>
      </div>
      <span class="flex items-center gap-2 text-[22px]/[30px] font-bold">
        <input id="retention" form="settings-form" type="number" name="retention" min="1" max="50" required value="{{ old('retention', $retention) }}" class="w-16 rounded-[13px] border border-[#e0e2e6] px-2 py-0.5 text-[20px]/[28px] font-bold" /> tahun
      </span>
      <p class="text-[12px]/[17px] text-baak-muted">Dihitung sejak tanggal terbit</p>
    </x-baak.card>
    <x-baak.card class="flex flex-col gap-[7px] px-[19px] py-[17px]">
      <div class="flex items-center justify-between gap-2">
        <span class="text-[13px]/[18px] font-semibold text-baak-muted">Cadangan otomatis</span>
        <span class="shrink-0 rounded-[11px] bg-[#dff4e3] p-[7px]"><x-baak.icon name="shield-success-16" /></span>
      </div>
      <strong class="text-[22px]/[30px] font-bold">Setiap hari</strong>
      <p class="text-[12px]/[17px] text-baak-muted">{{ $backup ? 'Terakhir ' . BaakUi::dateTime($backup->at) : 'Belum ada cadangan' }}</p>
      <div class="flex flex-wrap gap-x-3 gap-y-1 text-[12px]/[17px] font-semibold text-baak-green">
        <form method="POST" action="{{ $isPreview ? '#' : route('admin.backups.create') }}" @if($isPreview) data-preview-form @endif>@csrf<button type="submit" class="cursor-pointer hover:underline">Buat sekarang</button></form>
        @if($backup && !$isPreview)<a href="{{ route('admin.backups.download') }}" class="hover:underline">Unduh</a>@endif
      </div>
    </x-baak.card>
    <x-baak.card class="flex flex-col gap-[7px] px-[19px] py-[17px]">
      <div class="flex items-center justify-between gap-2">
        <span class="text-[13px]/[18px] font-semibold text-baak-muted">Kabar WhatsApp</span>
        <span class="shrink-0 rounded-[11px] bg-[#fff2d6] p-[7px]"><x-baak.icon name="bell-amber-16" /></span>
      </div>
      <strong class="text-[22px]/[30px] font-bold">Belum aktif</strong>
      <p class="text-[12px]/[17px] text-baak-muted">Butuh akun WhatsApp Business dari kampus</p>
    </x-baak.card>
  </div>
@endsection
