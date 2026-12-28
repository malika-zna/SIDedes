<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="referrer" content="no-referrer" />
  <title>Aktifkan akun · SIDedes</title>
  <link rel="icon" href="{{ asset('images/baak/logo-28.svg') }}" type="image/svg+xml">
  @vite(['resources/css/app.css'])
</head>

<body class="flex min-h-screen flex-col items-center justify-center bg-baak-page px-4 py-10 font-inter text-baak-ink antialiased">
  @php $input = 'mt-1.5 block w-full rounded-[15px] border border-[#e0e2e6] bg-white px-3.5 py-[11px] text-[14px]/[20px]'; @endphp
  <main class="w-full max-w-[420px]">
    <x-baak.card class="flex flex-col gap-5 px-6 py-8 sm:px-9">
      <div class="flex flex-col items-center gap-2 text-center">
        <x-baak.icon name="logo-42" class="size-16" />
        <h1 class="text-[26px]/[34px] font-bold tracking-[-0.4px]">{{ $invitation ? 'Aktifkan akun Anda' : 'Undangan tidak berlaku' }}</h1>
        <p class="text-[14px]/[20px] text-baak-muted">{{ $invitation ? 'Buat kata sandi untuk masuk ke SIDedes' : 'Tautan ini sudah dipakai atau melewati batas waktu. Minta Admin SIDedes mengirim ulang undangan.' }}</p>
      </div>

      @if($invitation)
        <dl class="flex flex-col gap-2.5 rounded-[22px] bg-baak-box px-4 py-3.5">
          <x-baak.field label="Nama">{{ $invitation->name }}</x-baak.field>
          <x-baak.field label="Email untuk masuk">{{ $invitation->email }}</x-baak.field>
          <x-baak.field label="Peran">{{ \App\Support\AdminUi::label($invitation->role) }}</x-baak.field>
        </dl>
        @if($errors->any())
          <p role="alert" class="rounded-[18px] bg-[#fde8e4] px-4 py-2.5 text-[13px]/[18px] font-semibold text-[#9a3b2e]">{{ $errors->first() }}</p>
        @endif
        <form method="POST" action="{{ route('invitations.accept', $token) }}" class="flex flex-col gap-4">
          @csrf
          <input type="text" name="username" value="{{ $invitation->email }}" autocomplete="username" hidden readonly>
          <div>
            <label for="password" class="text-[13px]/[18px] font-semibold">Kata sandi baru</label>
            <input id="password" name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password" class="{{ $input }}" />
            <p class="mt-1 text-[12px]/[17px] text-baak-muted">Minimal 12 karakter</p>
          </div>
          <div>
            <label for="password_confirmation" class="text-[13px]/[18px] font-semibold">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12" maxlength="72" autocomplete="new-password" class="{{ $input }}" />
          </div>
          <x-baak.button type="submit" variant="primary" class="mt-1 !py-3">Aktifkan akun</x-baak.button>
        </form>
      @else
        <x-baak.button :href="route('login')">Ke halaman masuk</x-baak.button>
      @endif
    </x-baak.card>
  </main>
</body>

</html>
