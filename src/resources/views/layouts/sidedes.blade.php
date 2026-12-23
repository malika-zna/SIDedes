<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="referrer" content="no-referrer" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>{{ $title ?? 'SIDedes · STIKES Malang' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: ui-sans-serif, system-ui, -apple-system, sans-serif; }
    dialog::backdrop { background: rgba(11, 26, 47, 0.65); }
  </style>
</head>
<body
  class="min-h-screen bg-[#f4f7fb] text-[#142842]"
  data-open-modal="{{ session('open_modal', '') }}"
  data-token="{{ request('token', old('token', '')) }}"
>
  @php
    $user = auth()->user() ?? ($previewUser ?? null);
    $role =$user?->role; // MAHASISWA | BAAK | HRD | ADMIN
    $canCreate = in_array($role, ['MAHASISWA', 'HRD'], true);
    $initials =$user
      ? collect(explode(' ', $user->name))->take(2)->map(fn($p) => mb_substr($p, 0, 1))->implode('')
      : '';
  @endphp

  @auth
    <aside
      id="sidedes-sidebar"
      aria-label="Navigasi utama"
      class="fixed inset-y-0 left-0 z-30 hidden w-[244px] flex-col bg-[#10233c] text-white lg:flex"
    >
      <div class="flex min-h-[84px] items-center gap-3 border-b border-[#2b3d56] px-5">
        <div class="grid size-10 shrink-0 place-items-center rounded-[10px] bg-[#efc477] text-[#172c46]">
          @include('partials.icon', ['name' => 'school', 'size' => 24])
        </div>
        <div>
          <div class="text-lg leading-tight font-bold tracking-[.035em]">SIDedes<span class="text-[#efc477]">.</span></div>
          <div class="text-sm text-[#b8c8da]">STIKES Malang</div>
        </div>
        <button type="button" class="ml-auto grid size-11 place-items-center lg:hidden" data-close-menu aria-label="Tutup menu">
          @include('partials.icon', ['name' => 'close'])
        </button>
      </div>

      <nav class="space-y-1 px-4 pt-6">
        <p class="mb-2 px-3 text-xs font-semibold tracking-[.13em] text-[#acbed4]">MENU UTAMA</p>
        <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-[#233c59] text-[#f4ca81]' : 'text-[#c1cfdf] hover:bg-[#1c3450] hover:text-white' }}">
          @include('partials.icon', ['name' => 'grid', 'size' => 19]) Dashboard
        </a>
        @if($canCreate)
          <button type="button" data-open-create class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm font-medium text-[#c1cfdf] hover:bg-[#1c3450] hover:text-white">
            @include('partials.icon', ['name' => 'file', 'size' => 19]) {{ $role === 'HRD' ? 'Buat Surat' : 'Pengajuan Surat' }}
          </button>
        @endif
        <a href="{{ route('letters.index') }}" class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-medium {{ request()->routeIs('letters.*') ? 'bg-[#233c59] text-[#f4ca81]' : 'text-[#c1cfdf] hover:bg-[#1c3450] hover:text-white' }}">
          @include('partials.icon', ['name' => 'history', 'size' => 19])
          {{ $role === 'MAHASISWA' ? 'Riwayat Pengajuan' : ($role === 'ADMIN' ? 'Seluruh Surat' : 'Antrean Surat') }}
        </a>
        @if($role === 'ADMIN')
          <a href="{{ route('activity.index') }}" class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-medium {{ request()->routeIs('activity.*') ? 'bg-[#233c59] text-[#f4ca81]' : 'text-[#c1cfdf] hover:bg-[#1c3450] hover:text-white' }}">
            @include('partials.icon', ['name' => 'users', 'size' => 19]) Log Aktivitas
          </a>
        @endif

        <p class="mt-7 mb-2 px-3 text-xs font-semibold tracking-[.13em] text-[#acbed4]">LAYANAN</p>
        <button type="button" data-open-modal="validate" class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm font-medium text-[#c1cfdf] hover:bg-[#1c3450] hover:text-white">
          @include('partials.icon', ['name' => 'shield', 'size' => 19]) Validasi Surat
        </button>
        <button type="button" data-open-modal="help" class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm font-medium text-[#c1cfdf] hover:bg-[#1c3450] hover:text-white">
          @include('partials.icon', ['name' => 'help', 'size' => 19]) Pusat Bantuan
        </button>
      </nav>

      <div class="mt-auto px-4 pb-5 pt-8">
        <div class="flex items-center gap-3 rounded-xl border border-[#344b67] bg-[#1a304b] p-3">
          <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-[#2b435e] text-[#efc477]">
            @include('partials.icon', ['name' => 'shield', 'size' => 18])
          </div>
          <div>
            <div class="text-sm font-semibold">Portal {{ $role === 'MAHASISWA' ? 'Mahasiswa' :$role }}</div>
            <div class="text-sm text-[#bdcadd]">SIDedes · STIKES Malang</div>
          </div>
        </div>
      </div>
    </aside>

    <div id="sidedes-backdrop" data-close-menu class="fixed inset-0 z-20 hidden bg-slate-950/50 lg:hidden"></div>
  @endauth

  <div class="@auth lg:ml-[244px] @endauth">
    <header class="flex min-h-[73px] items-center justify-between gap-3 border-b border-[#e2e8ef] bg-white px-4 sm:px-7 lg:px-8">
      <div class="flex items-center gap-3">
        @auth
          <button type="button" data-toggle-menu aria-label="Buka navigasi" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-[#dce3eb] bg-white px-2.5 text-[#233954] lg:hidden">
            @include('partials.icon', ['name' => 'menu'])
          </button>
        @endauth
        <p class="hidden items-center gap-2 text-sm text-[#52657d] sm:flex">
          <span>SIDedes</span>
          @include('partials.icon', ['name' => 'right', 'size' => 13])
          <span class="font-semibold text-[#172c47]">{{ $breadcrumb ?? 'Dashboard' }}</span>
        </p>
        <span class="font-bold sm:hidden">SIDedes</span>
      </div>

      @auth
        <div class="relative flex items-center gap-2 sm:gap-4">
          <button type="button" data-open-modal="notifications" aria-label="Notifikasi" class="relative grid size-11 place-items-center rounded-lg text-[#344c67] hover:bg-slate-100">
            @include('partials.icon', ['name' => 'bell'])
            @if(($pendingCount ?? 0) > 0)
              <span class="absolute top-2 right-2 size-2 rounded-full bg-[#bb7825] ring-2 ring-white"></span>
            @endif
          </button>

          <div class="h-8 w-px bg-[#e3e9f0]"></div>

          <button type="button" data-toggle-profile class="flex min-h-11 items-center gap-2 rounded-lg px-1.5 text-left hover:bg-slate-50">
            <span class="grid size-9 place-items-center rounded-full bg-[#e7eef7] text-sm font-bold text-[#31567c]">{{ $initials }}</span>
            <span class="hidden sm:block">
              <span class="block text-sm font-bold">{{ $user->name }}</span>
              <span class="block text-sm text-[#52657d]">{{ $role === 'MAHASISWA' ? 'Mahasiswa' :$role }}</span>
            </span>
            @include('partials.icon', ['name' => 'chevron', 'size' => 15])
          </button>

          <div id="sidedes-profile-menu" class="absolute right-0 top-[calc(100%+8px)] z-10 hidden min-w-52 rounded-xl border border-[#e1e7ee] bg-white p-2 shadow-sm">
            <button type="button" data-open-modal="profile" class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-[#dce3eb] bg-white px-4 text-sm font-semibold text-[#233954] hover:bg-slate-50">
              Lihat profil
            </button>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
              @csrf
              <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-[#dce3eb] bg-white px-4 text-sm font-semibold text-[#233954] hover:bg-slate-50">
                Keluar
              </button>
            </form>
          </div>
        </div>
      @else
        <button type="button" data-open-modal="validate" class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-[#dce3eb] bg-white px-4 text-sm font-semibold text-[#233954] hover:bg-slate-50">
          @include('partials.icon', ['name' => 'shield', 'size' => 17]) Validasi Surat
        </button>
      @endauth
    </header>

    <main class="mx-auto max-w-[1600px] px-4 pt-6 pb-4 sm:px-7 lg:px-8">
      @if(session('notice'))
        <div role="status" class="mb-4 flex items-center justify-between gap-2 rounded-lg bg-emerald-100 px-4 py-2 text-sm text-emerald-900">
          <span>{{ session('notice') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div role="alert" class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-800">
          {{ $errors->first() }}
        </div>
      @endif

      @yield('content')

      <footer class="mt-5 flex flex-wrap justify-between gap-2 border-t border-[#e0e7ef] pt-3 text-sm text-[#52657d]">
        <span>© {{ now()->year }} SIDedes · STIKES Malang</span>
      </footer>
    </main>
  </div>

  @include('partials.dialogs')

  <script>
    (function () {
      const dialog = document.getElementById('sidedes-dialog');
      const titleEl = document.getElementById('sidedes-dialog-title');
      const sidebar = document.getElementById('sidedes-sidebar');
      const backdrop = document.getElementById('sidedes-backdrop');
      const profileMenu = document.getElementById('sidedes-profile-menu');

      const titles = {
        create: 'Buat Pengajuan',
        validate: 'Validasi Surat',
        detail: 'Detail Surat',
        help: 'Pusat Bantuan',
        profile: 'Profil Akun',
        notifications: 'Notifikasi',
      };

      function setMenu(open) {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('hidden', !open);
        sidebar.classList.toggle('flex', open);
        backdrop.classList.toggle('hidden', !open);
      }

      function closeProfile() {
        profileMenu?.classList.add('hidden');
      }

      function openModal(name, letter = null) {
        closeProfile();
        setMenu(false);
        if (!dialog) return;

        if (titleEl) titleEl.textContent = titles[name] ?? '';

        dialog.querySelectorAll('[data-panel]').forEach((panel) => {
          panel.classList.toggle('hidden', panel.getAttribute('data-panel') !== name);
        });

        if (name === 'detail' && letter) {
          const cat = dialog.querySelector('[data-detail-category]');
          const status = dialog.querySelector('[data-detail-status]');
          const purpose = dialog.querySelector('[data-detail-purpose]');
          const note = dialog.querySelector('[data-detail-note]');
          if (cat) cat.textContent = letter.category ?? 'Surat';
          if (status) status.textContent = letter.status ?? '-';
          if (purpose) purpose.textContent = letter.purpose ?? '';
          if (note) note.textContent = letter.note ?? '';
        }

        if (!dialog.open) dialog.showModal();
      }

      document.querySelectorAll('[data-open-modal]').forEach((el) => {
        el.addEventListener('click', () => openModal(el.getAttribute('data-open-modal')));
      });

      document.querySelectorAll('[data-open-create]').forEach((el) => {
        el.addEventListener('click', () => openModal('create'));
      });

      document.querySelectorAll('[data-open-detail]').forEach((el) => {
        el.addEventListener('click', () => {
          try {
            const letter = JSON.parse(el.getAttribute('data-open-detail') || '{}');
            openModal('detail', letter);
          } catch (_) {
            openModal('detail');
          }
        });
      });

      document.querySelectorAll('[data-close-dialog]').forEach((el) => {
        el.addEventListener('click', () => dialog?.close());
      });

      dialog?.addEventListener('cancel', (e) => {
        e.preventDefault();
        dialog.close();
      });

      document.querySelector('[data-toggle-menu]')?.addEventListener('click', () => {
        const isOpen = sidebar && !sidebar.classList.contains('hidden');
        setMenu(!isOpen);
      });

      document.querySelectorAll('[data-close-menu]').forEach((el) => {
        el.addEventListener('click', () => setMenu(false));
      });

      document.querySelector('[data-toggle-profile]')?.addEventListener('click', (e) => {
        e.stopPropagation();
        profileMenu?.classList.toggle('hidden');
      });

      document.addEventListener('click', (e) => {
        if (profileMenu && !profileMenu.contains(e.target)) closeProfile();
      });

      const initialModal = document.body.getAttribute('data-open-modal');
      const initialToken = document.body.getAttribute('data-token');
      if (initialToken) {
        const input = dialog?.querySelector('input[name="token"]');
        if (input) input.value = initialToken;
        openModal('validate');
      } else if (initialModal) {
        openModal(initialModal);
      }
    })();
  </script>
</body>
</html>