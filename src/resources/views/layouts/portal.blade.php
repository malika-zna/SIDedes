{{-- Kerangka halaman desain hijau, dipakai layouts/baak, mahasiswa, hrd, dan admin lewat $portal --}}
@php
  $isPreview = App\Support\BaakUi::isPreview();
  $user = auth()->user() ?? ($previewUser ?? null);
  $helpActive = $active === 'help';
@endphp
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="referrer" content="no-referrer" />
  <title>{{ $breadcrumb }} · SIDedes</title>
  <link rel="icon" href="{{ asset('images/baak/logo-28.svg') }}" type="image/svg+xml">
  @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-baak-page font-inter text-baak-ink antialiased">
  <aside id="baak-sidebar" aria-label="Navigasi utama"
    class="fixed inset-y-4 left-4 z-30 hidden w-56 flex-col gap-[30px] overflow-y-auto rounded-[32px] bg-white px-[11px] pt-[21px] pb-[15px] shadow-[0_10px_14px_#1f6f5417] lg:flex">
    <a href="{{ $portal['home'] }}" class="flex items-center gap-[11px]">
      <x-baak.icon name="logo-42" />
      <span>
        <span class="block text-[22px]/[29px] font-bold">SIDedes</span>
        <span class="block text-[10px]/[13px] font-medium whitespace-nowrap text-baak-muted">STIKes Kendedes Malang</span>
      </span>
    </a>

    <nav class="flex flex-1 flex-col gap-[5px]">
      <p class="px-2.5 py-[5px] text-[12px]/[16px] font-semibold text-baak-muted">Ruang kerja</p>
      @foreach($portal['menu'] as [$key, $label, $icon, $href])
        @php $isActive = $active === $key; @endphp
        <a href="{{ $href }}" @if($isActive) aria-current="page" @endif
          @class([
            'flex items-center gap-2.5 rounded-[21px] px-2.5 py-3 text-[13px]/[17px] transition',
            'bg-baak-green font-bold text-white' => $isActive,
            'font-medium text-baak-menu hover:bg-baak-box' => !$isActive,
          ])>
          <x-baak.icon :name="$icon" @class(['brightness-0 invert' => $isActive]) />
          <span class="flex-1 tracking-[-0.2px] whitespace-nowrap">{{ $label }}</span>
          @if($isActive)<x-baak.icon name="chevron-white-14" />@endif
        </a>
      @endforeach
    </nav>

    <div class="border-t border-[#d9e9e2] pt-3">
      <a href="{{ $portal['help'] }}" @if($helpActive) aria-current="page" @endif
        @class([
          'flex items-center gap-[11px] rounded-[21px] px-2.5 py-3 text-[13px]/[17px] transition',
          'bg-baak-green font-bold text-white' => $helpActive,
          'font-medium text-baak-menu hover:bg-baak-box' => !$helpActive,
        ])>
        <x-baak.icon name="help-18" @class(['brightness-0 invert' => $helpActive]) />
        <span class="flex-1">Pusat bantuan</span>
        @if($helpActive)<x-baak.icon name="chevron-white-14" />@endif
      </a>
      <p class="mt-2 px-2.5 text-[10px]/[14px] font-medium text-baak-muted">SIDedes &nbsp;/&nbsp; Portal persuratan</p>
    </div>
  </aside>
  <div id="baak-backdrop" class="fixed inset-0 z-20 hidden bg-baak-ink/40 lg:hidden"></div>

  <div class="flex min-h-screen flex-col lg:ml-60">
    <header class="flex items-center justify-between gap-3 px-4 py-3 sm:px-8">
      <div class="flex min-w-0 items-center gap-3">
        <button type="button" id="baak-menu-button" aria-label="Buka navigasi" aria-controls="baak-sidebar" aria-expanded="false"
          class="grid size-11 shrink-0 cursor-pointer place-items-center rounded-full bg-white shadow-baak-top lg:hidden">
          @include('partials.icon', ['name' => 'menu', 'size' => 18])
        </button>
        <nav aria-label="Lokasi halaman" class="hidden items-center gap-[9px] text-[13px]/[17px] sm:flex">
          <span class="text-baak-muted">{{ $portal['section'] }}</span>
          <x-baak.icon name="chevron-gray-14" />
          <span class="font-semibold">{{ $breadcrumb }}</span>
        </nav>
      </div>

      <div class="flex items-center gap-3.5">
        <details class="relative" data-popover>
          <summary aria-label="Notifikasi"
            class="cursor-pointer list-none rounded-[22px] bg-white p-[13px] shadow-baak-top [&::-webkit-details-marker]:hidden">
            <x-baak.icon name="bell-18" />
            @if($portal['alert'] ?? false)<span class="absolute top-2.5 right-2.5 size-2 rounded-full bg-[#d97706] ring-2 ring-white"></span>@endif
          </summary>
          <div class="absolute right-0 z-20 mt-2 w-64 rounded-[22px] border border-baak-border bg-white p-4 text-[13px]/[18px] shadow-baak-card">
            <p class="font-bold">Notifikasi</p>
            <p class="mt-1 text-baak-muted">
              {{ $portal['notice'] }}
            </p>
            <a href="{{ $portal['noticeLink'][1] }}" class="mt-2 inline-block font-semibold text-baak-green hover:underline">{{ $portal['noticeLink'][0] }}</a>
          </div>
        </details>

        <details class="relative" data-popover>
          <summary
            class="flex cursor-pointer list-none items-center gap-2.5 rounded-[22px] bg-white py-1 pr-4 pl-1 shadow-baak-top [&::-webkit-details-marker]:hidden">
            <span class="rounded-[18px] bg-[#e1f1fd] p-[9px]"><x-baak.icon name="account-18" /></span>
            <span>
              <span class="block max-w-40 truncate text-[13px]/[17px] font-semibold">{{ $user?->name }}</span>
              <span class="block text-[11px]/[15px] font-medium text-baak-muted">{{ $portal['role'] }}</span>
            </span>
          </summary>
          <div class="absolute right-0 z-20 mt-2 w-56 rounded-[22px] border border-baak-border bg-white p-4 text-[13px]/[18px] shadow-baak-card">
            <p class="font-bold">{{ $user?->name }}</p>
            <p class="mt-0.5 break-words text-baak-muted">{{ $user?->email ?? $portal['account'] }}</p>
            @if(!$isPreview)
              <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <x-baak.button type="submit" class="w-full">Keluar</x-baak.button>
              </form>
            @endif
          </div>
        </details>
      </div>
    </header>

    <main class="flex flex-1 flex-col gap-[18px] px-4 pt-6 pb-[22px] sm:px-8">
      @if(session('notice'))
        <p role="status" class="rounded-[18px] bg-[#dff4e3] px-4 py-2.5 text-[13px]/[18px] font-semibold text-[#24633a]">{{ session('notice') }}</p>
      @endif
      @if($errors->any())
        <p role="alert" class="rounded-[18px] bg-[#fde8e4] px-4 py-2.5 text-[13px]/[18px] font-semibold text-[#9a3b2e]">{{ $portal['error'] ?? $errors->first() }}</p>
      @endif

      @yield('content')

      <footer class="mt-auto flex flex-wrap justify-between gap-2 pt-2 text-[11px]/[15px] text-baak-muted">
        <span class="font-semibold">STIKes Kendedes Malang</span>
        @if($isPreview || !empty($sampleData))<span class="font-medium">Data contoh SIDedes</span>@endif
      </footer>
    </main>
  </div>

  <p id="baak-toast" role="status"
    class="pointer-events-none fixed bottom-6 left-1/2 z-40 -translate-x-1/2 rounded-[19px] bg-baak-ink px-4 py-2.5 text-[13px]/[18px] font-semibold text-white opacity-0 transition-opacity"></p>

  <script>
    (function () {
      const sidebar = document.getElementById('baak-sidebar');
      const backdrop = document.getElementById('baak-backdrop');
      const menuButton = document.getElementById('baak-menu-button');
      const popovers = document.querySelectorAll('[data-popover]');
      const toast = document.getElementById('baak-toast');
      let toastTimer;

      function setMenu(open) {
        sidebar.classList.toggle('hidden', !open);
        sidebar.classList.toggle('flex', open);
        backdrop.classList.toggle('hidden', !open);
        menuButton.setAttribute('aria-expanded', String(open));
      }

      function showToast(message) {
        toast.textContent = message;
        toast.classList.remove('opacity-0');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.add('opacity-0'), 2600);
      }

      // Formulir petugas di /preview hanya contoh, jadi tidak dikirim.
      document.querySelectorAll('[data-preview-form]').forEach((form) => form.addEventListener('submit', (event) => {
        event.preventDefault();
        showToast('Mode pratinjau. Login untuk mengirim formulir.');
      }));

      menuButton.addEventListener('click', () => setMenu(true));
      backdrop.addEventListener('click', () => setMenu(false));

      document.addEventListener('click', (event) => {
        popovers.forEach((popover) => {
          if (!popover.contains(event.target)) popover.open = false;
        });

        const pending = event.target.closest('[data-unavailable]');
        if (pending) showToast(pending.dataset.unavailable);
      });

      document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        popovers.forEach((popover) => { popover.open = false; });
        if (!backdrop.classList.contains('hidden')) setMenu(false);
      });
    })();
  </script>
  @stack('scripts')
</body>

</html>
