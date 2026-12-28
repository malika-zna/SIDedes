<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk · SIDedes</title>
  <link rel="icon" href="{{ asset('images/baak/logo-28.svg') }}" type="image/svg+xml">
  @vite(['resources/css/app.css'])
</head>

<body class="flex min-h-screen flex-col items-center justify-center bg-baak-page px-4 py-10 font-inter text-baak-ink antialiased">
  @php $input = 'mt-1.5 block w-full rounded-[15px] border border-[#d5e6df] bg-white px-3.5 py-[11px] text-[14px]/[20px] placeholder:text-[#7b9089]'; @endphp
  <main class="w-full max-w-[420px]">
    <x-baak.card class="flex flex-col gap-5 px-6 py-8 sm:px-9">
      <div class="flex flex-col items-center gap-2 text-center">
        <x-baak.icon name="logo-42" class="size-16" />
        <h1 class="text-[26px]/[34px] font-bold tracking-[-0.4px]">Masuk ke SIDedes</h1>
        <p class="text-[14px]/[20px] text-baak-muted">Layanan surat STIKes Kendedes Malang</p>
      </div>

      @if(session('notice'))
        <p role="status" class="rounded-[18px] bg-[#dff4e3] px-4 py-2.5 text-[13px]/[18px] font-semibold text-[#24633a]">{{ session('notice') }}</p>
      @endif
      @if($errors->any())
        <p role="alert" class="rounded-[18px] bg-[#fde8e4] px-4 py-2.5 text-[13px]/[18px] font-semibold text-[#9a3b2e]">{{ $errors->first() }}</p>
      @endif

      <form method="POST" action="{{ route('login.submit') }}" class="flex flex-col gap-4">
        @csrf
        <div>
          <label for="email" class="text-[13px]/[18px] font-semibold">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@contoh.ac.id" class="{{ $input }}" />
        </div>
        <div>
          <label for="password" class="text-[13px]/[18px] font-semibold">Kata sandi</label>
          <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="{{ $input }}" />
        </div>
        <x-baak.button type="submit" variant="primary" class="mt-1 !py-3">Masuk</x-baak.button>
      </form>
      <p class="text-center text-[12px]/[17px] text-baak-muted">Belum punya akun atau lupa kata sandi? Hubungi Admin SIDedes.</p>
    </x-baak.card>
    <p class="mt-4 text-center text-[13px]/[18px] text-baak-muted">Menerima surat dari kami? <a href="{{ route('letters.validate.form') }}" class="font-semibold text-baak-green hover:underline">Periksa keasliannya</a></p>
  </main>
</body>

</html>
