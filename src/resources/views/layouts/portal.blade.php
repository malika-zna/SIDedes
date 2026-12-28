{{-- Kerangka halaman desain hijau, dipakai layouts/baak dan layouts/mahasiswa lewat $portal --}}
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
    class="fixed inset-y-4 left-4 z-30 hidden w-56 flex-col gap-[30px] overflow-y-auto rounded-banner bg-white px-3 pt-[21px] pb-[15px] border border-baak-border lg:flex">
    <a href="{{ $portal['home'] }}" class="flex items-center gap-2.5">
      <x-baak.icon name="logo-42" />
      <span>
        <span class="block text-[22px]/[29px] font-bold">SIDedes</span>
        <span class="block text-note font-medium whitespace-nowrap text-baak-muted">STIKes Kendedes Malang</span>
      </span>
    </a>

    <nav class="flex flex-1 flex-col gap-1.5">
      <p class="px-2.5 py-[5px] text-note font-semibold text-baak-muted">Ruang kerja</p>
      @foreach($portal['menu'] as [$key, $label, $icon, $href])
        @php $isActive = $active === $key; @endphp
        <a href="{{ $href }}" @if($isActive) aria-current="page" @endif
          @class([
            'flex items-center gap-2.5 rounded-control px-3 py-3 text-body transition',
            'bg-baak-green font-semibold text-white' => $isActive,
            'font-medium text-baak-menu hover:bg-baak-box' => !$isActive,
          ])>
          <x-baak.icon :name="$icon" @class(['brightness-0 invert' => $isActive]) />
          <span class="flex-1">{{ $label }}</span>
          @if($isActive)<x-baak.icon name="chevron-white-14" />@endif
        </a>
      @endforeach
    </nav>

    <div class="border-t border-baak-border pt-3">
      <a href="{{ $portal['help'] }}" @if($helpActive) aria-current="page" @endif
        @class([
          'flex items-center gap-2.5 rounded-control px-2.5 py-3 text-body transition',
          'bg-baak-green font-semibold text-white' => $helpActive,
          'font-medium text-baak-menu hover:bg-baak-box' => !$helpActive,
        ])>
        <x-baak.icon name="help-18" @class(['brightness-0 invert' => $helpActive]) />
        <span class="flex-1">Pusat bantuan</span>
        @if($helpActive)<x-baak.icon name="chevron-white-14" />@endif
      </a>
      <p class="mt-2 px-2.5 text-note font-medium text-baak-muted">SIDedes &nbsp;/&nbsp; Portal persuratan</p>
    </div>
  </aside>
  <div id="baak-backdrop" class="fixed inset-0 z-20 hidden bg-baak-ink/40 lg:hidden"></div>

  <div class="flex min-h-screen flex-col lg:ml-60">
    <header class="flex items-center justify-between gap-3 px-4 py-3 sm:px-8">
      <div class="flex min-w-0 items-center gap-3">
        <button type="button" id="baak-menu-button" aria-label="Buka navigasi" aria-controls="baak-sidebar" aria-expanded="false"
          class="grid size-11 shrink-0 cursor-pointer place-items-center rounded-control bg-white border border-baak-border lg:hidden">
          @include('partials.icon', ['name' => 'menu', 'size' => 18])
        </button>
        <nav aria-label="Lokasi halaman" class="hidden items-center gap-2.5 text-body sm:flex">
          <span class="text-baak-muted">{{ $portal['section'] }}</span>
          <x-baak.icon name="chevron-gray-14" />
          <span class="font-semibold">{{ $breadcrumb }}</span>
        </nav>
      </div>

      <div class="flex items-center gap-3.5">
        <details class="relative" data-popover>
          <summary aria-label="Notifikasi"
            class="cursor-pointer list-none rounded-control bg-white p-[13px] border border-baak-border [&::-webkit-details-marker]:hidden">
            <x-baak.icon name="bell-18" />
          </summary>
          <div class="absolute right-0 z-20 mt-2 w-64 rounded-control border border-baak-border bg-white p-4 text-body shadow-baak-card">
            <p class="font-bold">Notifikasi</p>
            <p class="mt-1 text-baak-muted">
              {{ $portal['notice'] }}
            </p>
            <a href="{{ $portal['noticeLink'][1] }}" class="mt-2 inline-block font-semibold text-baak-green hover:underline">{{ $portal['noticeLink'][0] }}</a>
          </div>
        </details>

        <details class="relative" data-popover>
          <summary
            class="flex cursor-pointer list-none items-center gap-2.5 rounded-control bg-white py-[5px] pr-3.5 pl-1.5 border border-baak-border [&::-webkit-details-marker]:hidden">
            <span class="rounded-full bg-baak-soft p-2"><x-baak.icon name="account-18" /></span>
            <span>
              <span class="block max-w-40 truncate text-body font-semibold">{{ $user?->name }}</span>
              <span class="block text-note font-medium text-baak-muted">{{ $portal['role'] }}</span>
            </span>
          </summary>
          <div class="absolute right-0 z-20 mt-2 w-56 rounded-control border border-baak-border bg-white p-4 text-body shadow-baak-card">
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

    <main class="flex flex-1 flex-col gap-4.5 px-4 pt-6 pb-[22px] sm:px-8">
      @if(session('notice'))
        <p role="status" class="rounded-control bg-baak-success px-4 py-2.5 text-body font-semibold text-baak-success-ink">{{ session('notice') }}</p>
      @endif
      @if($errors->any())
        <p role="alert" class="rounded-control bg-baak-red px-4 py-2.5 text-body font-semibold text-baak-red-ink">{{ $portal['error'] ?? $errors->first() }}</p>
      @endif

      @yield('content')

      <footer class="mt-auto flex flex-wrap justify-between gap-2 pt-2 text-note text-baak-muted">
        <span class="font-semibold">STIKes Kendedes Malang</span>
        @if($isPreview || !empty($sampleData))<span class="font-medium">Data contoh SIDedes</span>@endif
      </footer>
    </main>
  </div>

  <p id="baak-toast" role="status"
    class="pointer-events-none fixed bottom-6 left-1/2 z-40 -translate-x-1/2 rounded-control bg-baak-ink px-4 py-2.5 text-body font-semibold text-white opacity-0 transition-opacity"></p>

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

      menuButton.addEventListener('click', () => setMenu(true));
      backdrop.addEventListener('click', () => setMenu(false));

      document.addEventListener('click', (event) => {
        popovers.forEach((popover) => {
          if (!popover.contains(event.target)) popover.open = false;
        });

        const pending = event.target.closest('[data-unavailable]');
        if (pending) {
          toast.textContent = pending.dataset.unavailable;
          toast.classList.remove('opacity-0');
          clearTimeout(toastTimer);
          toastTimer = setTimeout(() => toast.classList.add('opacity-0'), 2600);
        }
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
