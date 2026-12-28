@extends('layouts.admin', ['breadcrumb' => 'Dasbor', 'active' => 'dashboard'])

@section('content')
  @php
    use App\Support\AdminUi;
    use App\Support\BaakUi;

    $firstName = explode(' ', trim(($previewUser ?? auth()->user())->name))[0];
    $users = array_sum($roleTotals);
    $totals = collect(['MAHASISWA', 'BAAK', 'HRD', 'ADMIN'])->mapWithKeys(fn($role) => [AdminUi::label($role) => $roleTotals[$role]])->all();
    $styles = [
      'invite' => ['bg-[#fff2d6]', 'users-amber-17'], 'role' => ['bg-[#dff4e3]', 'shield-success-17'],
      'config' => ['bg-[#dff4e3]', 'doc-success-17'], 'template' => ['bg-[#dff4e3]', 'doc-success-17'],
    ];
  @endphp

  <x-baak.heading :title="'Halo, ' . $firstName" description="Pantau akun, hak akses, dan aktivitas persuratan kampus"><x-baak.today /></x-baak.heading>

  <x-baak.hero label="Administrasi sistem" title="Kelola akses ke layanan surat" text="Atur akun dan izin untuk BAAK, HRD, mahasiswa, dan admin"
    :href="BaakUi::url('/users')" button="Kelola pengguna" icon="users-green-16">
    <div class="flex w-full flex-col gap-3">
      <div class="flex items-center gap-3">
        <span class="shrink-0 rounded-full bg-white p-2.5"><x-baak.icon name="users-green-20" /></span>
        <div>
          <p class="text-[22px]/[27px] font-bold">{{ $pendingInvites }}</p>
          <p class="text-[12px]/[17px] text-baak-menu">undangan belum diterima</p>
        </div>
      </div>
      <a href="{{ BaakUi::url('/users', ['tab' => 'undangan']) }}" class="flex items-center justify-center gap-2 rounded-[17px] bg-white px-4 py-2 text-[12px]/[17px] font-semibold text-baak-green transition hover:bg-baak-soft">
        Tinjau undangan<x-baak.icon name="arrow-green-13" />
      </a>
    </div>
  </x-baak.hero>

  <div class="grid grid-cols-2 gap-3.5 xl:grid-cols-4">
    <x-baak.metric label="Pengguna aktif" :value="$users" hint="Dari semua peran" icon="users-green-16" tone="green" />
    <x-baak.metric label="Peran tersedia" :value="count(AdminUi::ROLES)" hint="BAAK, HRD, Mahasiswa, Admin" icon="shield-blue-16" tone="blue" />
    <x-baak.metric label="Template aktif" :value="array_sum($activeTemplates)" :hint="($activeTemplates['AKD'] ?? 0) . ' akademik, ' . ($activeTemplates['HRD'] ?? 0) . ' kepegawaian'" icon="doc-success-16" tone="green" />
    <x-baak.metric label="Undangan tertunda" :value="$pendingInvites" hint="Menunggu diterima" icon="clock-amber-16" tone="amber" />
  </div>

  <div class="grid items-stretch gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_330px]">
    <section class="rounded-[30px] bg-white pt-[15px] pb-2 shadow-baak-card">
      <div class="flex flex-wrap items-center justify-between gap-2 px-5">
        <div>
          <h2 class="text-[18px]/[25px] font-bold">Aktivitas sistem terbaru</h2>
          <p class="mt-0.5 text-[13px]/[18px] text-baak-muted">Perubahan akun, akses, dan konfigurasi</p>
        </div>
        <a href="{{ BaakUi::url('/activity') }}" class="inline-flex items-center gap-2 rounded-[17px] bg-baak-soft px-[13px] py-[7px] text-[12px]/[17px] font-semibold text-baak-green transition hover:bg-[#d3ecdf]">
          Lihat semua<x-baak.icon name="arrow-green-13" />
        </a>
      </div>
      <ul class="mt-2.5 px-5">
        @forelse($logs as $log)
          @php
            $waiting = $log->kind === 'invite' && empty($log->accepted_at);
            [$circle, $icon] = $waiting || $log->kind !== 'invite' ? $styles[$log->kind] : ['bg-[#dff4e3]', 'users-success-17'];
          @endphp
          <li class="border-b border-[#e6f1ec] last:border-0">
            <a href="{{ BaakUi::url('/activity', ['pilih' => $log->id]) }}" class="flex items-center gap-3 py-[9px] hover:bg-baak-row">
              <span class="rounded-full p-[9.5px] {{ $circle }}"><x-baak.icon :name="$icon" /></span>
              <span class="min-w-0 flex-1">
                <span class="block truncate text-[14px]/[19px] font-semibold">{{ $log->title }}</span>
                <span class="block truncate text-[12px]/[17px] text-baak-muted">{{ $log->actor }}</span>
              </span>
              <span class="shrink-0 sm:w-24"><x-baak.badge :label="$waiting ? 'Menunggu' : 'Selesai'" /></span>
              <span class="hidden w-[50px] shrink-0 text-[12px]/[17px] text-baak-muted sm:block">{{ BaakUi::date($log->created_at) }}</span>
              <x-baak.icon name="chevron-gray-14" />
            </a>
          </li>
        @empty
          <li class="py-10 text-center text-[13px]/[18px] text-baak-muted">Belum ada aktivitas</li>
        @endforelse
      </ul>
    </section>
    <x-baak.bars title="Pengguna per peran" :description="'Dari ' . $users . ' akun aktif'" :totals="$totals" />
  </div>
@endsection
