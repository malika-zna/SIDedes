<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="referrer" content="no-referrer" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>{{ $title ?? 'SIDedes · STIKes Kendedes Malang' }}</title>
  <link rel="icon" href="{{ asset('d black.svg') }}" type="image/svg+xml" media="(prefers-color-scheme: light)">
  <link rel="icon" href="{{ asset('d white.svg') }}" type="image/svg+xml" media="(prefers-color-scheme: dark)">
  @vite(['resources/css/app.css'])
  <style>
    dialog::backdrop {
      background: rgba(11, 26, 47, 0.65);
    }
  </style>
</head>

<body class="min-h-screen bg-[#f5f6f8] text-[#18181b] antialiased" data-open-modal="{{ session('open_modal', '') }}"
  data-token="{{ request('token', old('token', '')) }}">
  @php
    $isPreview = isset($previewUser); // <-- Wajib ditambahkan agar tidak error
    $user = auth()->user() ?? ($previewUser ?? null);
    $role = $user?->role ?? 'MAHASISWA'; // MAHASISWA | BAAK | HRD | ADMIN
    $roleLabels = [
      'MAHASISWA' => 'Mahasiswa',
      'BAAK' => 'BAAK',
      'HRD' => 'HRD',
      'ADMIN' => 'Admin',
    ];
    $sectionLabels = [
      'MAHASISWA' => 'Layanan surat',
      'BAAK' => 'Surat akademik',
      'HRD' => 'Surat kepegawaian',
      'ADMIN' => 'Administrasi sistem',
    ];

    $navUrl = function (string $path, array $query = []) use ($isPreview, $role) {
      if ($isPreview) {
        $path = '/preview' . ($path === '/' ? '/dashboard' : $path);
        $query = array_merge(['role' => $role], $query);
      }
      return url($path) . ($query ? '?' . http_build_query($query) : '');
    };
  @endphp

  @if($user)
    <aside id="sidedes-sidebar" aria-label="Navigasi utama"
      class="fixed inset-y-0 left-0 z-30 hidden w-[240px] flex-col bg-[#1b1926] text-white lg:flex">
      <!-- Brand -->
      <div class="flex min-h-[78px] items-center gap-3 px-5 pt-2">
        <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-[#2e2b3f] text-white">
          @include('partials.icon', ['name' => 'file', 'size' => 19])
        </div>
        <div>
          <div class="text-[17px] leading-tight font-bold tracking-tight">SIDedes</div>
          <div class="text-[11px] text-[#9e9ab0]">STIKes Kendedes Malang</div>
        </div>
        <button type="button" class="ml-auto grid size-10 place-items-center lg:hidden" data-close-menu
          aria-label="Tutup menu">
          @include('partials.icon', ['name' => 'close'])
        </button>
      </div>

      <!-- Menu Utama -->
      <!-- Menu Utama -->
      <nav class="flex-1 space-y-1 px-3.5 pt-5">
        <p class="mb-2.5 px-3 text-[10px] font-bold tracking-[.14em] text-[#8d88a1] uppercase">RUANG KERJA</p>

        @php
          $isDashboard = request()->routeIs('dashboard') || request()->is('preview/dashboard');
          $isCreate = request()->routeIs('letters.create') || request()->is('preview/letters/create');
          $isArchive = request()->query('status') === 'Terbit';
          $isMyLetters = !$isCreate && !$isArchive && (
            request()->routeIs('letters.index', 'letters.show', 'letters.edit', 'letters.confirmation', 'letters.resubmit-confirmation', 'letters.preview') ||
            request()->is('letters*', 'preview/letters*')
          );

          $activeClass = 'bg-[#d9f972] font-semibold text-[#18181b]';
          $inactiveClass = 'text-[#c9c5d8] hover:bg-[#272436] hover:text-white';
        @endphp

        <!-- Dasbor -->
        <a href="{{ $navUrl('/') }}"
          class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isDashboard ? $activeClass : $inactiveClass }}">
          <span class="flex items-center gap-3">
            @include('partials.icon', ['name' => 'grid', 'size' => 17]) Dasbor
          </span>
          @if($isDashboard)
            <span class="text-xs">›</span>
          @endif
        </a>

        @if($role === 'MAHASISWA')
          <!-- Ajukan surat -->
          <a href="{{ $navUrl('/letters/create') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isCreate ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'file', 'size' => 17]) Ajukan surat
            </span>
            @if($isCreate)
              <span class="text-xs">›</span>
            @endif
          </a>

          <!-- Pengajuan saya -->
          <a href="{{ $navUrl('/letters') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isMyLetters ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'history', 'size' => 17]) Pengajuan saya
            </span>
            @if($isMyLetters)
              <span class="text-xs">›</span>
            @endif
          </a>

          <!-- Arsip surat -->
          <a href="{{ $navUrl('/letters', ['status' => 'Terbit']) }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isArchive ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'file', 'size' => 17]) Arsip surat
            </span>
            @if($isArchive)
              <span class="text-xs">›</span>
            @endif
          </a>
        @elseif($role === 'BAAK')
          @php
            $baakStatus = request()->query('status');
            $isBaakIssued = request()->routeIs('baak.letters.published') ||
              request()->is('preview/letters/*/published') ||
              in_array($baakStatus, ['Terbit', 'Diverifikasi']);

            $isBaakTemplates = request()->routeIs('baak.templates*') ||
              request()->is('templates*', 'preview/templates*');

            $isBaakArchive = request()->routeIs('baak.archive*') ||
              request()->is('archive*', 'preview/archive*');

            $isBaakQueue = !$isBaakIssued && !$isBaakTemplates && !$isBaakArchive && (
              request()->routeIs(
                'letters.index',
                'baak.letters.verify',
                'baak.letters.revision-form',
                'baak.letters.template-preview',
                'baak.letters.publish-confirm'
              ) ||
              request()->is('letters*', 'preview/letters*')
            );
          @endphp

          <!-- Antrean verifikasi -->
          <a href="{{ $navUrl('/letters') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isBaakQueue ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'history', 'size' => 17]) Antrean verifikasi
            </span>
            @if($isBaakQueue)
              <span class="text-xs">›</span>
            @endif
          </a>

          <!-- Surat terbit -->
          <a href="{{ $navUrl('/letters', ['status' => 'Terbit']) }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isBaakIssued ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'check', 'size' => 17]) Surat terbit
            </span>
            @if($isBaakIssued)
              <span class="text-xs">›</span>
            @endif
          </a>

          <!-- Templat surat -->
          <a href="{{ $navUrl('/templates') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isBaakTemplates ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'file', 'size' => 17]) Templat surat
            </span>
            @if($isBaakTemplates)
              <span class="text-xs">›</span>
            @endif
          </a>

          <!-- Arsip akademik -->
          <a href="{{ $navUrl('/archive') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isBaakArchive ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'file', 'size' => 17]) Arsip akademik
            </span>
            @if($isBaakArchive)
              <span class="text-xs">›</span>
            @endif
          </a>
        @elseif($role === 'HRD')
          @php
            $hrdStatus = request()->query('status');
            $isHrdIssued = $hrdStatus === 'Terbit';
            $isHrdTemplates = request()->routeIs('letters.create') || request()->is('preview/letters/create');
            $isHrdArchive = request()->is('archive*', 'preview/archive*');
            $isHrdQueue = !$isHrdIssued && !$isHrdTemplates && !$isHrdArchive && (
              request()->routeIs('letters.index', 'letters.show') ||
              request()->is('letters*', 'preview/letters*')
            );
          @endphp

          <a href="{{ $navUrl('/letters') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isHrdQueue ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'history', 'size' => 17]) Permohonan pegawai
            </span>
            @if($isHrdQueue)
              <span class="text-xs">›</span>
            @endif
          </a>

          <a href="{{ $navUrl('/letters', ['status' => 'Terbit']) }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isHrdIssued ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'check', 'size' => 17]) Surat terbit
            </span>
            @if($isHrdIssued)
              <span class="text-xs">›</span>
            @endif
          </a>

          <a href="{{ $navUrl('/letters/create') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isHrdTemplates ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'file', 'size' => 17]) Templat surat
            </span>
            @if($isHrdTemplates)
              <span class="text-xs">›</span>
            @endif
          </a>

          <a href="{{ $navUrl('/archive') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isHrdArchive ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'file', 'size' => 17]) Arsip kepegawaian
            </span>
            @if($isHrdArchive)
              <span class="text-xs">›</span>
            @endif
          </a>
        @elseif($role === 'ADMIN')
          @php
            $isAdminUsers = request()->routeIs('admin.users*') || request()->is('admin/users*', 'preview/admin/users*');
            $isAdminRoles = request()->routeIs('admin.roles*') || request()->is('admin/roles*', 'preview/admin/roles*');
            $isAdminConfig = request()->routeIs('admin.config*') || request()->is('admin/config*', 'preview/admin/config*');
            $isAdminActivity = request()->routeIs('activity.index', 'admin.activity*') || request()->is('activity*', 'admin/activity*', 'preview/activity*', 'preview/admin/activity*');
          @endphp

          <a href="{{ $navUrl('/admin/users') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isAdminUsers ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'users', 'size' => 17]) Pengguna
            </span>
            @if($isAdminUsers)
              <span class="text-xs">&rsaquo;</span>
            @endif
          </a>

          <a href="{{ $navUrl('/admin/roles') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isAdminRoles ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'shield', 'size' => 17]) Peran &amp; akses
            </span>
            @if($isAdminRoles)
              <span class="text-xs">&rsaquo;</span>
            @endif
          </a>

          <a href="{{ $navUrl('/letters') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isAdminConfig ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'file', 'size' => 17]) Konfigurasi surat
            </span>
            @if($isAdminConfig)
              <span class="text-xs">&rsaquo;</span>
            @endif
          </a>

          <a href="{{ $navUrl('/admin/activity') }}"
            class="flex min-h-10 items-center justify-between rounded-lg px-3 text-[13px] font-medium transition {{ $isAdminActivity ? $activeClass : $inactiveClass }}">
            <span class="flex items-center gap-3">
              @include('partials.icon', ['name' => 'clock', 'size' => 17]) Log aktivitas
            </span>
            @if($isAdminActivity)
              <span class="text-xs">&rsaquo;</span>
            @endif
          </a>
        @endif
      </nav>

      <!-- Footer Sidebar -->
      <div class="mt-auto px-4 pb-5">
        <button type="button" data-open-modal="help"
          class="flex min-h-10 w-full items-center gap-2.5 rounded-lg px-2 text-left text-[13px] font-medium text-[#c9c5d8] hover:text-white">
          @include('partials.icon', ['name' => 'help', 'size' => 17]) Pusat bantuan
        </button>
        <div class="mt-3 border-t border-[#2c293d] pt-3 text-[11px] text-[#7c7791]">
          SIDedes &nbsp;/&nbsp; Portal persuratan
        </div>
      </div>
    </aside>

    <div id="sidedes-backdrop" data-close-menu class="fixed inset-0 z-20 hidden bg-slate-950/50 lg:hidden"></div>
  @endif

  <div class="{{ $user ? 'lg:ml-[240px]' : '' }}">
    <!-- Topbar -->
    <header
      class="flex min-h-[68px] items-center justify-between gap-3 border-b border-[#e5e7eb] bg-white px-4 sm:px-7 lg:px-8">
      <div class="flex items-center gap-3">
        @if($user)
          <button type="button" data-toggle-menu aria-label="Buka navigasi"
            class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#e5e7eb] bg-white px-2.5 text-[#18181b] lg:hidden">
            @include('partials.icon', ['name' => 'menu'])
          </button>
        @endif
        <p class="flex items-center gap-2 text-[13px] text-[#71717a]">
          <span>{{ $sectionLabels[$role] ?? 'Layanan surat' }}</span>
          <span>›</span>
          <span class="font-semibold text-[#18181b]">{{ $breadcrumb ?? 'Dasbor' }}</span>
        </p>
      </div>

      @if($user)
        <div class="relative flex items-center gap-3">
          <button type="button" data-open-modal="notifications" aria-label="Notifikasi"
            class="relative grid size-9 place-items-center rounded-lg border border-[#e5e7eb] bg-white text-[#52525b] hover:bg-slate-50">
            @include('partials.icon', ['name' => 'bell', 'size' => 17])
            @if(($pendingCount ?? 0) > 0)
              <span class="absolute top-1.5 right-1.5 size-1.5 rounded-full bg-amber-500"></span>
            @endif
          </button>

          <button type="button" data-toggle-profile
            class="flex items-center gap-2.5 rounded-lg px-1.5 py-1 text-left hover:bg-slate-50">
            <span class="grid size-9 place-items-center rounded-lg border border-[#e5e7eb] bg-[#f8fafc] text-[#52525b]">
              @include('partials.icon', ['name' => 'users', 'size' => 17])
            </span>
            <span class="hidden leading-tight sm:block">
              <span class="block text-[13px] font-semibold text-[#18181b]">{{ $user->name }}</span>
              <span class="block text-[11px] text-[#71717a]">{{ $roleLabels[$role] ?? $role }}</span>
            </span>
            @include('partials.icon', ['name' => 'chevron', 'size' => 15])
          </button>

          <div id="sidedes-profile-menu"
            class="absolute right-0 top-[calc(100%+8px)] z-10 hidden min-w-52 rounded-xl border border-[#e5e7eb] bg-white p-2 shadow-sm">
            <button type="button" data-open-modal="profile"
              class="inline-flex min-h-10 w-full items-center justify-center rounded-lg border border-[#e5e7eb] bg-white px-4 text-sm font-semibold text-[#18181b] hover:bg-slate-50">
              Lihat profil
            </button>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
              @csrf
              <button type="submit"
                class="inline-flex min-h-10 w-full items-center justify-center rounded-lg border border-[#e5e7eb] bg-white px-4 text-sm font-semibold text-[#18181b] hover:bg-slate-50">
                Keluar
              </button>
            </form>
          </div>
        </div>
      @else
        <button type="button" data-open-modal="validate"
          class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-4 text-sm font-semibold text-[#18181b] hover:bg-slate-50">
          @include('partials.icon', ['name' => 'shield', 'size' => 17]) Validasi Surat
        </button>
      @endif
    </header>

    <main class="mx-auto max-w-[1600px] px-4 pt-6 pb-4 sm:px-7 lg:px-8">
      @if(session('notice'))
        <div role="status"
          class="mb-4 flex items-center justify-between gap-2 rounded-lg bg-emerald-100 px-4 py-2 text-sm text-emerald-900">
          <span>{{ session('notice') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div role="alert" class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-800">
          {{ $errors->first() }}
        </div>
      @endif

      @yield('content')

      <footer class="mt-6 flex flex-wrap justify-between gap-2 border-t border-[#e5e7eb] pt-3 text-xs text-[#71717a]">
        <span>© {{ now()->year }} {{ isset($previewUser) ? 'Data contoh · ' : '' }}SIDedes · STIKes Kendedes
          Malang</span>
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
        if (!name) return; // Cegah modal terbuka jika nama kosong
        closeProfile();
        setMenu(false);
        if (!dialog) return;

        const targetPanel = dialog.querySelector(`[data-panel="${name}"]`);
        if (!targetPanel) return; // Cegah modal kosong terbuka

        if (titleEl) titleEl.textContent = titles[name] ?? '';

        dialog.querySelectorAll('[data-panel]').forEach((panel) => {
          panel.classList.toggle('hidden', panel !== targetPanel);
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

      // Gunakan event delegation untuk tombol close & open
      document.addEventListener('click', (e) => {
        if (e.target.closest('[data-close-dialog]')) {
          dialog?.close();
          return;
        }

        const openBtn = e.target.closest('[data-open-modal]');
        if (openBtn) {
          const modalName = openBtn.getAttribute('data-open-modal');
          if (modalName) openModal(modalName);
        }
      });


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