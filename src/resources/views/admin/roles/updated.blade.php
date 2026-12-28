@extends('layouts.admin', ['breadcrumb' => 'Peran & akses', 'active' => 'roles'])

@section('content')
  @php
    use App\Support\AdminUi;
    use App\Support\BaakUi;
    $firstName = explode(' ', $target->name)[0];
  @endphp

  <x-baak.heading title="Akses diperbarui" description="Perubahan peran telah tersimpan dan berlaku untuk pengguna yang dipilih" />
  <section class="flex items-center gap-[13px] rounded-[28px] bg-baak-green px-[18px] py-[13px] text-white">
    <span class="p-2.5"><x-baak.icon name="shield-white-22" /></span>
    <div class="min-w-0">
      <h2 class="text-[22px]/[31px] font-bold">Peran {{ $target->name }} kini {{ AdminUi::label($log->after) }}</h2>
      <p class="mt-0.5 text-[12px]/[17px] text-[#e2f3ed]">Akses {{ AdminUi::label($log->before) }} sudah dicabut. {{ $firstName }} kini dapat {{ AdminUi::ROLES[$log->after][5] }}.</p>
    </div>
  </section>

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="flex flex-col gap-4 px-[19px] py-[17px]">
      <x-baak.section-title title="Rincian perubahan" :description="'Perubahan atas akun ' . AdminUi::userId($target->id) . ' telah dicatat di log aktivitas'" />
      <dl class="grid gap-x-4 gap-y-[13px] sm:grid-cols-2">
        <x-baak.field label="Peran sebelumnya">{{ AdminUi::label($log->before) }}</x-baak.field>
        <x-baak.field label="Peran sekarang">{{ AdminUi::label($log->after) }}</x-baak.field>
        <x-baak.field label="Diubah oleh">{{ $log->actor }}, {{ AdminUi::label($log->actor_role) }}</x-baak.field>
        <x-baak.field label="Tanggal">{{ BaakUi::date($log->created_at, 'j F Y') }}</x-baak.field>
        <div class="sm:col-span-2"><x-baak.field label="Alasan perubahan">{{ $log->note }}</x-baak.field></div>
      </dl>
      <div class="h-px bg-baak-line"></div>
      <div class="flex flex-wrap items-center justify-between gap-2">
        <x-baak.button :href="BaakUi::url('/users')" icon="users-green-16">Kembali ke pengguna</x-baak.button>
        <x-baak.button :href="BaakUi::url('/activity', ['pilih' => $log->id])" variant="primary" icon="clock-white-16">Lihat log aktivitas</x-baak.button>
      </div>
    </x-baak.card>
    <x-baak.account :user="$target" :role="$target->role" />
  </div>
@endsection
