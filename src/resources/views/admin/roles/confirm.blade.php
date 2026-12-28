@extends('layouts.admin', ['breadcrumb' => 'Peran & akses', 'active' => 'roles'])

@section('content')
  @php
    use App\Support\AdminUi;
    use App\Support\BaakUi;

    $isPreview = BaakUi::isPreview();
    [$old, $new] = [AdminUi::label($target->role), AdminUi::label($draft['role'])];
  @endphp

  <x-baak.heading title="Konfirmasi perubahan akses" description="Pastikan peran baru dan dampaknya sudah sesuai dengan tanggung jawab pengguna" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="flex flex-col gap-4 px-[19px] py-[17px]">
      <x-baak.section-title :title="'Ganti peran ' . $target->name . '?'" :description="'Setelah disimpan, peran utama akun akan berubah dari ' . $old . ' menjadi ' . $new" />
      <div class="grid gap-3.5 sm:grid-cols-2">
        <div class="rounded-[22px] border border-baak-border bg-baak-box px-[19px] py-4">
          <p class="mb-2 text-[12px]/[17px] font-semibold text-baak-muted">Sebelum</p>
          <x-baak.badge :label="$old" :tone="AdminUi::tone($target->role)" />
        </div>
        <div class="rounded-[22px] border border-[#d6ecda] bg-[#eef9f0] px-[19px] py-4">
          <p class="mb-2 text-[12px]/[17px] font-semibold text-baak-muted">Sesudah</p>
          <x-baak.badge :label="$new" :tone="AdminUi::tone($draft['role'])" />
        </div>
      </div>
      <dl><x-baak.field label="Alasan perubahan">{{ $draft['reason'] }}</x-baak.field></dl>
      <x-baak.note :title="'Akses ' . $old . ' akan dicabut'" icon="shield-amber-16" tone="amber">Pengguna tidak lagi dapat {{ AdminUi::ROLES[$target->role][6] }}</x-baak.note>
      <x-baak.note title="Perubahan dicatat" icon="clock-green-16">Log aktivitas mencatat akun yang diubah, peran sebelum dan sesudah, serta Admin yang menyimpan</x-baak.note>
      <div class="h-px bg-baak-line"></div>
      <div class="flex flex-wrap items-center justify-between gap-2">
        <x-baak.button :href="BaakUi::url('/users/' . $target->id . '/role')">Kembali ke pengaturan</x-baak.button>
        <form method="POST" action="{{ $isPreview ? '#' : route('admin.roles.save', $target) }}" @if($isPreview) data-preview-form @endif>
          @csrf
          <x-baak.button type="submit" variant="primary" icon="shield-white-16">Simpan perubahan</x-baak.button>
        </form>
      </div>
    </x-baak.card>
    <x-baak.account :user="$target" />
  </div>
@endsection
