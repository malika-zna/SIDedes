@extends('layouts.admin', ['breadcrumb' => 'Konfigurasi surat', 'active' => 'settings'])

@section('content')
  @php
    use App\Support\BaakUi;
    $isPreview = BaakUi::isPreview();
    $failed = old('role') . '|' . old('prodi');
  @endphp

  <x-baak.heading title="Penanda tangan" description="Isi nama pejabat yang tercantum di surat dan penggantinya saat cuti">
    <x-baak.button :href="BaakUi::url('/settings')" icon="back-green-16">Kembali ke konfigurasi</x-baak.button>
  </x-baak.heading>

  <div class="flex flex-col gap-4">
    @foreach($slots as $slot)
      @php
        $row = $slot->row;
        $isFailed = $errors->any() && $failed === "{$slot->role}|{$slot->prodi}";
        $value = fn(string $key, $current) => $isFailed ? old($key) : $current;
        $using = $isFailed ? (bool) old('use_substitute') : !empty($row?->use_substitute);
        $columns = [
          ['name', 'Nama pejabat *', $row->name ?? '', 'Nama lengkap dan gelar', true], ['nidn', 'NIDN atau NIP *', $row->nidn_nip ?? '', 'Contoh: 0715048201', true],
          ['substitute_name', 'Nama pengganti', $row->substitute_name ?? '', 'Dipakai saat pejabat cuti', false], ['substitute_nidn', 'NIDN atau NIP pengganti', $row->substitute_nidn ?? '', '', false],
        ];
      @endphp
      <x-baak.card class="px-[19px] py-[17px]">
        <form method="POST" action="{{ $isPreview ? '#' : route('admin.officials.save') }}" @if($isPreview) data-preview-form @endif class="flex flex-col gap-[13px]">
          @csrf
          <input type="hidden" name="role" value="{{ $slot->role }}">
          <input type="hidden" name="prodi" value="{{ $slot->prodi }}">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-[17px]/[24px] font-bold">{{ $slot->label }}</h2>
            <x-baak.badge :label="$using ? 'Memakai pengganti' : (filled($row->name ?? null) ? 'Aktif' : 'Belum diisi')" :tone="$using || blank($row->name ?? null) ? 'amber' : 'green'" />
          </div>
          <div class="grid gap-x-3.5 gap-y-[13px] sm:grid-cols-2 xl:grid-cols-4">
            @foreach($columns as [$key, $label, $current, $placeholder, $required])
              @php $id = "{$key}-{$loop->parent->index}"; $error = $isFailed ? $errors->first($key) : null; @endphp
              <div>
                <label for="{{ $id }}" class="text-[12px]/[17px] font-semibold">{{ $label }}</label>
                <input id="{{ $id }}" name="{{ $key }}" value="{{ $value($key, $current) }}" placeholder="{{ $placeholder }}" maxlength="150" @required($required)
                  class="mt-1.5 block w-full rounded-[15px] border bg-white px-3 py-[9px] text-[14px]/[20px] placeholder:text-[#6b7280] {{ $error ? 'border-[#c2513f]' : 'border-[#e0e2e6]' }}" />
                @if($error)<p class="mt-1 text-[12px]/[17px] font-medium text-[#9a3b2e]">{{ $error }}</p>@endif
              </div>
            @endforeach
          </div>
          <div class="flex flex-wrap items-center justify-between gap-3">
            <label class="flex cursor-pointer items-center gap-2.5 text-[13px]/[18px] font-semibold">
              <input type="checkbox" name="use_substitute" value="1" role="switch" @checked($using) class="size-[18px] accent-baak-green" />
              Pakai pengganti sekarang
            </label>
            <x-baak.button type="submit" variant="primary" icon="shield-white-16">Simpan</x-baak.button>
          </div>
        </form>
      </x-baak.card>
    @endforeach
  </div>
  <x-baak.note title="Tulisan jabatan pengganti" icon="info-green-16">Jika pengganti dipakai, jabatan di surat ditulis dengan awalan Plh. (Pelaksana Harian), misalnya Plh. Wakil Ketua III Bidang Kemahasiswaan.</x-baak.note>
@endsection
