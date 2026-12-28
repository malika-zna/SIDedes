@extends('layouts.admin', ['breadcrumb' => 'Peran & akses', 'active' => 'roles'])

@section('content')
  @php
    use App\Support\AdminUi;
    use App\Support\BaakUi;
  @endphp

  <x-baak.heading title="Peran & akses" description="Bandingkan izin tiap peran dan kelola penugasan peran pengguna" />

  <div class="grid gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach(AdminUi::ROLES as $key => [$label, $tone, $icon, $duty])
      <x-baak.card class="flex flex-col gap-[7px] px-[19px] py-[17px]">
        <div class="flex items-center justify-between gap-2">
          <h2 class="text-[15px]/[21px] font-bold">{{ $label }}</h2>
          <span class="shrink-0 rounded-[11px] bg-baak-soft p-[7px]"><x-baak.icon :name="$icon" /></span>
        </div>
        <strong class="text-[25px]/[31px] font-bold">{{ $roleTotals[$key] }}</strong>
        <p class="text-[12px]/[17px] text-baak-muted">{{ $duty }}</p>
      </x-baak.card>
    @endforeach
  </div>

  <x-baak.card class="overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-2 px-[18px] py-3.5">
      <x-baak.section-title title="Akses berdasarkan peran" description="Rangkuman izin utama untuk setiap peran di SIDedes" />
      <x-baak.button :href="BaakUi::url('/users')" icon="users-green-16">Kelola akses pengguna</x-baak.button>
    </div>
    <x-baak.table min-width="820px" :columns="['Kemampuan' => null] + array_fill_keys(AdminUi::roles(), 142)">
      @foreach(AdminUi::ABILITIES as $ability => $allowed)
        <tr @class(['bg-baak-row' => $loop->first])>
          <td class="font-semibold text-baak-ink">{{ $ability }}</td>
          @foreach(AdminUi::ROLES as $key => $role)
            <td>@if($key === $allowed)<x-baak.badge label="Diizinkan" />@else Tidak @endif</td>
          @endforeach
        </tr>
      @endforeach
    </x-baak.table>
    <p class="px-[18px] py-[17px] text-[12px]/[17px] font-medium text-baak-muted">Pengguna dihitung berdasarkan peran utama</p>
  </x-baak.card>
@endsection
