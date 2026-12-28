@props(['user', 'role' => null])
{{-- Panel akun di halaman ubah peran --}}
@php use App\Support\AdminUi; @endphp
<x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
  <p class="text-[12px]/[16px] font-semibold text-baak-green">Akun pengguna</p>
  <div>
    <h2 class="text-[19px]/[27px] font-bold break-words">{{ $user->name }}</h2>
    <p class="mt-1 text-[13px]/[18px] text-baak-muted">{{ AdminUi::about($user) }}</p>
  </div>
  <dl class="flex flex-col gap-[13px]">
    <x-baak.field label="Email akun">{{ $user->email }}</x-baak.field>
    <x-baak.field label="ID pengguna">{{ AdminUi::userId($user->id) }}</x-baak.field>
  </dl>
  <div class="h-px bg-baak-line"></div>
  <div><x-baak.badge label="Aktif" /></div>
  @if($role)
    <p class="flex items-center gap-2 text-[12px]/[17px] font-medium text-baak-muted">Peran utama <x-baak.badge :label="AdminUi::label($role)" :tone="AdminUi::tone($role)" /></p>
  @endif
</x-baak.card>
