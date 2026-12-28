@extends('layouts.admin', ['breadcrumb' => 'Log aktivitas', 'active' => 'activity'])

@section('content')
  @php
    use App\Support\AdminLog;
    use App\Support\AdminUi;
    use App\Support\BaakUi;

    $letters = $kind === 'surat';
    $kinds = array_map(fn($item) => $item[0], AdminLog::KINDS) + ['surat' => 'Aktivitas surat'];
    $all = collect($logs)->map(function ($log) {
      $log->day = BaakUi::date($log->created_at, 'Y-m-d');
      return $log;
    });
    $days = $all->pluck('created_at', 'day')->map(fn($time) => BaakUi::date($time, 'j F Y'));
    $day = $days->has(request('tanggal')) ? request('tanggal') : '';
    $visible = $day === '' ? $all : $all->where('day', $day)->values();
    $rows = BaakUi::paginate($visible, 8);
    $selected = $all->firstWhere('id', (int) request('pilih')) ?? $rows->first();
    $pick = fn($log) => request()->fullUrlWithQuery(['pilih' => $log->id]) . '#rincian';
    $inviteStatus = fn($log) => !empty($log->accepted_at) ? 'Sudah diterima' : 'Menunggu penerimaan';
    $pill = 'cursor-pointer appearance-none rounded-[17.5px] border py-2 pr-[13px] pl-[35px] text-[12px]/[17px] font-semibold';
  @endphp

  <x-baak.heading title="Log aktivitas" description="Tinjau siapa yang mengirim undangan atau mengubah hak akses, dan akun mana yang terdampak" />

  <x-baak.card class="overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-2 px-[18px] py-3.5">
      <x-baak.section-title :title="$letters ? 'Riwayat aktivitas surat' : 'Riwayat aktivitas Admin'"
        :description="$letters ? 'Pengajuan, pemeriksaan, penerbitan, dan unduhan surat' : 'Undangan, perubahan peran, konfigurasi, dan template surat'" />
      <form method="GET" action="{{ request()->url() }}" class="flex flex-wrap gap-2">
        @if(BaakUi::isPreview())<input type="hidden" name="role" value="ADMIN">@endif
        <span class="relative inline-flex">
          <x-baak.icon name="chevron-green-16" class="pointer-events-none absolute top-1/2 left-[13px] -translate-y-1/2" />
          <select name="jenis" aria-label="Jenis aktivitas" onchange="this.form.submit()" class="{{ $pill }} {{ isset($kinds[$kind]) ? 'border-[#a9d8c4] bg-baak-soft text-baak-green' : 'border-baak-border bg-white' }}">
            <option value="">Semua jenis aktivitas</option>
            @foreach($kinds as $value => $label)<option value="{{ $value }}" @selected($kind === $value)>{{ $kind === $value ? "Jenis: {$label}" : $label }}</option>@endforeach
          </select>
        </span>
        <span class="relative inline-flex">
          <x-baak.icon name="calendar-16" class="pointer-events-none absolute top-1/2 left-[13px] -translate-y-1/2" />
          <select name="tanggal" aria-label="Tanggal" onchange="this.form.submit()" class="{{ $pill }} border-baak-border bg-white">
            <option value="">Semua tanggal</option>
            @foreach($days as $value => $label)<option value="{{ $value }}" @selected($day === $value)>{{ $label }}</option>@endforeach
          </select>
        </span>
      </form>
    </div>

    <x-baak.table min-width="1000px" :columns="['Aktivitas' => null, 'Pelaku' => 165, $letters ? 'Pemohon' : 'Akun terdampak' => 220, $letters ? 'Surat' : 'Perubahan' => 225, 'Tanggal' => 130]"
      :empty="$rows->isEmpty() ? 'Belum ada aktivitas' : null">
      @foreach($rows as $log)
        @php $isSelected = $selected && $log->id === $selected->id; @endphp
        <tr @class(['!h-[68px]', 'bg-baak-row' => $isSelected])>
          <td>
            <a href="{{ $pick($log) }}" @if($isSelected) aria-current="true" @endif class="flex items-center gap-2.5">
              <span class="shrink-0 rounded-[11px] bg-baak-soft p-2"><x-baak.icon :name="$letters ? 'doc-green-17' : AdminLog::KINDS[$log->kind][1]" class="size-[17px]" /></span>
              <span class="min-w-0">
                <span class="block truncate font-semibold text-baak-ink hover:underline">{{ $log->title }}</span>
                <span class="mt-0.5 block text-[11px]/[16px]">{{ $letters ? 'Surat' : AdminLog::KINDS[$log->kind][0] }}</span>
              </span>
            </a>
          </td>
          <td><span class="block truncate font-semibold text-baak-ink">{{ $log->actor }}</span><span class="mt-0.5 block text-[11px]/[16px]">{{ AdminUi::label($log->actor_role) }}</span></td>
          <td><span class="block truncate font-semibold text-baak-ink">{{ $log->subject }}</span><span class="mt-0.5 block truncate text-[11px]/[16px]">{{ $log->subject_detail }}</span></td>
          <td>
            @if($log->kind === 'role')
              <span class="flex items-center gap-2"><x-baak.badge :label="AdminUi::label($log->before)" :tone="AdminUi::tone($log->before)" /><x-baak.icon name="arrow-muted-15" /><x-baak.badge :label="AdminUi::label($log->after)" :tone="AdminUi::tone($log->after)" /></span>
            @elseif($log->kind === 'invite')
              <span class="block text-[12px]/[17px] font-semibold text-baak-ink">Undangan peran {{ AdminUi::label($log->after) }} dikirim</span>
              <span @class(['mt-0.5 block text-[11px]/[16px] font-medium', 'text-[#7c4a05]' => empty($log->accepted_at), 'text-[#24633a]' => !empty($log->accepted_at)])>{{ $inviteStatus($log) }}</span>
            @elseif($log->before && $log->after && $log->before !== $log->after)
              <span class="line-clamp-2 text-[12px]/[17px] font-semibold text-baak-ink">{{ $log->before }} menjadi {{ $log->after }}</span>
            @else
              <span class="block truncate text-[12px]/[17px] font-semibold text-baak-ink">{{ $log->after ?? 'Selesai' }}</span>
            @endif
          </td>
          <td>{{ BaakUi::date($log->created_at, 'j F Y') }}</td>
        </tr>
      @endforeach
    </x-baak.table>
    <x-baak.pager :rows="$rows" noun="aktivitas" />
  </x-baak.card>

  @if($selected)
    @php
      $name = fn($value) => $selected->kind === 'role' ? AdminUi::label($value) : $value;
      [$title, $side, $who, $when] = match ($selected->kind) {
        'role' => ["Perubahan peran {$selected->subject}", 'Pelaku dan akun terdampak', 'Akun terdampak', 'Tanggal perubahan'],
        'invite' => ["Undangan {$selected->subject}", 'Pelaku dan penerima', 'Penerima undangan', 'Tanggal pengiriman'],
        'surat' => [$selected->after, 'Pelaku dan pemohon', 'Pemohon', 'Waktu'],
        default => [$selected->title, 'Pelaku dan perubahan', 'Yang diubah', 'Tanggal perubahan'],
      };
      $box = 'rounded-[20px] px-3 py-2.5';
    @endphp
    <div id="rincian" class="grid scroll-mt-4 items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
      <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
        <p class="text-[12px]/[16px] font-semibold text-baak-green">Rincian aktivitas terpilih</p>
        <h2 class="text-[19px]/[27px] font-bold break-words">{{ $title }}</h2>
        <dl class="grid gap-3.5 sm:grid-cols-2">
          @if($selected->kind === 'invite')
            <div class="{{ $box }} bg-baak-head text-baak-green"><x-baak.field label="Peran yang ditetapkan">{{ AdminUi::label($selected->after) }}</x-baak.field></div>
            <div class="{{ $box }} {{ empty($selected->accepted_at) ? 'bg-[#fff9ec] text-[#7c4a05]' : 'bg-[#eef9f0] text-[#24633a]' }}"><x-baak.field label="Status undangan">{{ $inviteStatus($selected) }}</x-baak.field></div>
          @elseif($selected->kind === 'surat')
            <div class="{{ $box }} bg-baak-box"><x-baak.field label="Aktivitas">{{ $selected->title }}</x-baak.field></div>
            <div class="{{ $box }} bg-[#eef9f0]"><x-baak.field label="Nomor">{{ $selected->subject_detail }}</x-baak.field></div>
          @else
            <div class="{{ $box }} bg-baak-box"><x-baak.field label="Sebelum">{{ $name($selected->before) ?? 'Belum ada' }}</x-baak.field></div>
            <div class="{{ $box }} bg-[#eef9f0]"><x-baak.field label="Sesudah">{{ $name($selected->after) ?? 'Selesai' }}</x-baak.field></div>
          @endif
        </dl>
        <div class="h-px bg-baak-line"></div>
        <dl>
          @if($selected->kind === 'role')
            <x-baak.field label="Alasan perubahan">{{ $selected->note }}</x-baak.field>
          @elseif($selected->kind === 'invite')
            <x-baak.field label="Email penerima">{{ $selected->subject_detail }}</x-baak.field>
          @elseif($selected->kind === 'surat')
            <x-baak.button :href="BaakUi::url('/letters/' . $selected->letter_id)" icon="chevron-green-16">Lihat riwayat surat</x-baak.button>
          @else
            <x-baak.field label="Keterangan">{{ $selected->subject_detail ?? 'Tidak ada keterangan' }}</x-baak.field>
          @endif
        </dl>
      </x-baak.card>
      <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
        <p class="text-[12px]/[16px] font-semibold text-baak-green">Informasi pencatatan</p>
        <h2 class="text-[17px]/[24px] font-bold">{{ $side }}</h2>
        <dl class="flex flex-col gap-[13px]">
          <x-baak.field label="Pelaku">{{ $selected->actor }}, {{ AdminUi::label($selected->actor_role) }}</x-baak.field>
          <x-baak.field :label="$who">{{ $selected->subject }}{{ $selected->kind === 'role' ? ", {$selected->subject_detail}" : '' }}</x-baak.field>
          <x-baak.field :label="$when">{{ BaakUi::dateTime($selected->created_at) }}</x-baak.field>
        </dl>
      </x-baak.card>
    </div>
  @endif
@endsection
