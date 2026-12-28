{{-- Halaman publik untuk memeriksa keaslian surat dari kode QR. Tidak perlu login. --}}
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="referrer" content="no-referrer" />
  <meta name="robots" content="noindex" />
  <title>Validasi surat · SIDedes</title>
  <link rel="icon" href="{{ asset('images/baak/logo-28.svg') }}" type="image/svg+xml">
  @vite(['resources/css/app.css'])
</head>

<body class="flex min-h-screen flex-col items-center bg-baak-page px-4 py-8 font-inter text-baak-ink antialiased sm:py-14">
  <a href="{{ route('login') }}" class="flex items-center gap-[11px]">
    <x-baak.icon name="logo-42" />
    <span>
      <span class="block text-[22px]/[29px] font-bold">SIDedes</span>
      <span class="block text-[11px]/[14px] font-medium text-baak-muted">STIKes Kendedes Malang</span>
    </span>
  </a>

  <main class="mt-8 flex w-full max-w-[480px] flex-col gap-4">
    @if($result)
      <x-baak.card class="flex flex-col gap-4 px-6 py-6" role="status">
        <div class="flex items-center gap-3">
          <span class="rounded-[15px] bg-[#dff4e3] p-2.5"><x-baak.icon name="check-success-18" /></span>
          <div>
            <h1 class="text-[22px]/[30px] font-bold">Surat terdaftar</h1>
            <p class="text-[13px]/[18px] text-baak-muted">Diterbitkan oleh STIKes Kendedes Malang</p>
          </div>
        </div>
        <div class="h-px bg-baak-line"></div>
        <dl class="flex flex-col gap-3.5">
          <x-baak.field label="Nomor surat">{{ $result->number }}</x-baak.field>
          <x-baak.field label="Jenis surat">{{ $result->title }}</x-baak.field>
          <x-baak.field label="Tanggal terbit">{{ \App\Support\BaakUi::date($result->issued_at, 'j F Y') }}</x-baak.field>
        </dl>
        <x-baak.note title="Cocokkan dengan surat yang Anda terima" icon="info-green-17">Nomor, jenis, dan tanggal di atas harus sama dengan yang tertulis di surat</x-baak.note>
      </x-baak.card>
    @elseif($error)
      <x-baak.card class="flex items-start gap-3 px-6 py-6" role="alert">
        <span class="rounded-[15px] bg-[#fde8e4] p-2.5"><x-baak.icon name="info-red-17" /></span>
        <div>
          <h1 class="text-[20px]/[27px] font-bold">Surat tidak dapat divalidasi</h1>
          <p class="mt-1 text-[13px]/[19px] text-baak-muted">{{ $error }}</p>
        </div>
      </x-baak.card>
    @endif

    <x-baak.card class="px-6 py-6">
      <form method="GET" action="{{ route('letters.validate.form') }}" class="flex flex-col gap-3.5">
        @if(!$result && !$error)
          <div>
            <h1 class="text-[22px]/[30px] font-bold">Validasi surat</h1>
            <p class="mt-1 text-[13px]/[19px] text-baak-muted">Pindai kode QR pada surat, atau ketik kode yang tertulis di sampingnya</p>
          </div>
        @endif
        <div>
          <label for="token" class="text-[12px]/[17px] font-semibold">{{ $result || $error ? 'Periksa surat lain' : 'Kode validasi' }}</label>
          <input id="token" name="token" value="{{ $result ? '' : $token }}" required maxlength="60" autocomplete="off" spellcheck="false" placeholder="48 huruf dan angka"
            class="mt-1.5 block w-full rounded-[15px] border border-[#d5e6df] bg-white px-3 py-[9px] font-mono text-[14px]/[20px] placeholder:font-inter placeholder:text-[#7b9089]" />
        </div>
        <x-baak.button type="submit" variant="primary">Periksa surat</x-baak.button>
      </form>
    </x-baak.card>
  </main>
</body>

</html>
