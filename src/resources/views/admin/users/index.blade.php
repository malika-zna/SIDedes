@extends('layouts.admin', ['breadcrumb' => 'Pengguna', 'active' => 'users'])

@section('content')
  @php
    use App\Support\AdminUi;
    use App\Support\BaakUi;
    use Illuminate\Support\Carbon;

    $isPreview = BaakUi::isPreview();
    $pending = request('tab') === 'undangan';
    $term = is_string(request('q')) ? request('q') : '';
    $role = isset(AdminUi::ROLES[request('peran')]) ? request('peran') : '';
    $source = collect($pending ? $invitations : $users);
    $visible = BaakUi::search($source, $term, ['name', 'email', 'nim']);
    $rows = BaakUi::paginate(($role === '' ? $visible : $visible->where('role', $role))->values(), $pending ? 5 : 8);
    $filtered = $term !== '' || $role !== '' ? $source->count() : null;
    $invited = session('invited');
  @endphp

  <x-baak.heading :title="$pending ? 'Undangan tertunda' : 'Pengguna'"
    :description="$pending ? 'Pantau undangan yang belum diterima dan kirim ulang bila diperlukan' : 'Kelola akun SIDedes dan tinjau peran yang diberikan kepada pengguna'">
    <x-baak.button :href="BaakUi::url('/users/invite')" variant="primary" icon="users-white-16">Undang pengguna</x-baak.button>
  </x-baak.heading>

  @if($pending && $invited)
    <section class="flex items-center gap-[13px] rounded-[28px] bg-baak-green px-[18px] py-[13px] text-white">
      <span class="p-2.5"><x-baak.icon name="users-white-22" /></span>
      <div class="min-w-0">
        <h2 class="text-[22px]/[31px] font-bold">{{ $invited['emailed'] ? 'Undangan berhasil dikirim' : 'Undangan berhasil dibuat' }}</h2>
        <p class="mt-0.5 text-[12px]/[17px] break-words text-[#e2f3ed]">
          {{ $invited['emailed'] ? 'Undangan ' . AdminUi::label($invited['role']) . " dikirim ke {$invited['email']}. Akun belum aktif." : 'Email otomatis belum diatur di server. Salin tautan di bawah, lalu kirim sendiri ke ' . $invited['email'] . '.' }}
        </p>
      </div>
    </section>
    @if($invited['link'])
      <x-baak.card class="flex flex-wrap items-center gap-2.5 px-[18px] py-3.5">
        <label for="invite-link" class="text-[13px]/[18px] font-semibold">Tautan aktivasi</label>
        <input id="invite-link" type="text" readonly value="{{ $invited['link'] }}" onfocus="this.select()"
          class="min-w-0 flex-1 basis-72 rounded-[15px] border border-[#e0e2e6] bg-baak-box px-3 py-[9px] text-[13px]/[18px]" />
        <x-baak.button id="copy-link">Salin tautan</x-baak.button>
        <p class="w-full text-[12px]/[17px] text-baak-muted">Berlaku 7 hari dan hanya ditampilkan sekali. Jika hilang, pilih Kirim ulang untuk membuat tautan baru.</p>
      </x-baak.card>
      @push('scripts')
        <script>
          document.getElementById('copy-link').addEventListener('click', async (event) => {
            const input = document.getElementById('invite-link');
            input.select();
            try { await navigator.clipboard.writeText(input.value); } catch { document.execCommand('copy'); }
            event.target.textContent = 'Tersalin';
          });
        </script>
      @endpush
    @endif
  @endif

  @unless($pending)
    <div class="grid gap-3.5 sm:grid-cols-3">
      <x-baak.stat label="Pengguna aktif" :value="count($users)" icon="users-green-16" tone="soft" />
      <x-baak.stat label="Undangan tertunda" :value="$pendingInvites" icon="clock-amber-16" tone="amber" />
      <x-baak.stat label="Peran tersedia" :value="count(AdminUi::ROLES)" icon="shield-blue-16" tone="blue" />
    </div>
  @endunless

  <x-baak.card class="overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-2 px-[18px] py-3.5">
      <nav aria-label="Daftar akun" class="flex flex-wrap gap-2">
        <x-baak.button :href="BaakUi::url('/users')" :variant="$pending ? 'outline' : 'primary'" :icon="$pending ? 'users-green-16' : 'users-white-16'" :aria-current="$pending ? null : 'page'">Pengguna aktif</x-baak.button>
        <x-baak.button :href="BaakUi::url('/users', ['tab' => 'undangan'])" :variant="$pending ? 'primary' : 'outline'" :icon="$pending ? 'clock-white-16' : 'clock-green-16'" :aria-current="$pending ? 'page' : null">Undangan tertunda ({{ $pendingInvites }})</x-baak.button>
      </nav>
      <x-baak.filters search="Cari nama atau email" width="164px" icon="shield-green-16" :options="AdminUi::roles()" option-name="peran" option-label="Semua peran" />
    </div>

    @if($pending)
      <x-baak.table min-width="920px" :columns="['Nama penerima' => null, 'Email undangan' => 250, 'Peran' => 110, 'Dikirim' => 104, 'Status' => 104, 'Tindakan' => 90]"
        :empty="$rows->isEmpty() ? 'Tidak ada undangan yang tertunda' : null">
        @foreach($rows as $item)
          <tr @class(['bg-baak-row' => $loop->first])>
            <td class="font-semibold text-baak-ink">{{ $item->name }}</td>
            <td class="truncate">{{ $item->email }}</td>
            <td><x-baak.badge :label="AdminUi::label($item->role)" :tone="AdminUi::tone($item->role)" /></td>
            <td>{{ BaakUi::date($item->sent_at, 'j M Y') }}</td>
            <td><x-baak.badge :label="Carbon::parse($item->expires_at, 'UTC')->isPast() ? 'Kedaluwarsa' : 'Menunggu'" /></td>
            <td>
              <form method="POST" action="{{ $isPreview ? '#' : route('admin.invitations.resend', $item->id) }}" @if($isPreview) data-preview-form @endif>
                @csrf
                <button type="submit" class="inline-flex cursor-pointer items-center gap-1.5 text-[12px]/[17px] font-semibold whitespace-nowrap text-baak-green hover:underline">
                  Kirim ulang<span class="sr-only"> undangan {{ $item->name }}</span><x-baak.icon name="chevron-green-13" />
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </x-baak.table>
      <x-baak.pager :rows="$rows" noun="undangan tertunda" :filtered-from="$filtered" />
    @else
      <x-baak.table min-width="920px" :columns="['Nama pengguna' => null, 'Email akun' => 290, 'Peran' => 130, 'Status' => 110, 'Tindakan' => 110]"
        :empty="$rows->isEmpty() ? 'Tidak ada pengguna yang cocok' : null">
        @foreach($rows as $item)
          <tr @class(['bg-baak-row' => $loop->first])>
            <td class="font-semibold text-baak-ink">{{ $item->name }}</td>
            <td class="truncate">{{ $item->email }}</td>
            <td><x-baak.badge :label="AdminUi::label($item->role)" :tone="AdminUi::tone($item->role)" /></td>
            <td><x-baak.badge label="Aktif" /></td>
            <td><x-baak.row-action :href="BaakUi::url('/users/' . $item->id . '/role')" :about="$item->name">Kelola akses</x-baak.row-action></td>
          </tr>
        @endforeach
      </x-baak.table>
      <x-baak.pager :rows="$rows" noun="pengguna aktif" :filtered-from="$filtered" />
    @endif
  </x-baak.card>
@endsection
