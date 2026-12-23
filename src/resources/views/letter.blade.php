<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>{{ $title }}</title>
  <style>
    @page {
      margin: 52px 62px 108px;
    }

    body {
      color: #142842;
      font-family: "DejaVu Sans", sans-serif;
      font-size: 11pt;
      line-height: 1.6;
    }

    header {
      text-align: center;
      border-bottom: 3px solid #142842;
      padding-bottom: 14px;
    }

    header strong {
      font-size: 19pt;
      letter-spacing: .06em;
    }

    h1 {
      font-size: 17pt;
      margin: 28px 0 0;
      text-align: center;
    }

    .number {
      margin-top: 2px;
      text-align: center;
    }

    dl {
      margin: 18px 0;
    }

    dt {
      font-weight: bold;
      margin-top: 9px;
    }

    dd {
      margin-left: 0;
      word-wrap: break-word;
      white-space: pre-wrap;
    }

    footer {
      position: fixed;
      bottom: -85px;
      height: 73px;
      left: 0;
      right: 0;
      border-top: 1px solid #142842;
      padding-top: 8px;
      font-size: 8pt;
    }

    footer img {
      float: left;
      width: 64px;
      height: 64px;
      margin-right: 14px;
    }
  </style>
</head>

<body>
  <header><strong>STIKES MALANG</strong><br>Sistem Informasi Surat Menyurat</header>
  <footer><img src="{{ $qr }}" alt="QR validasi surat"><strong>Validasi Surat SISURAT</strong><br>Pindai kode QR untuk
    memeriksa bahwa nomor surat terdaftar.<br>Token: {{ $token }}</footer>
  <h1>{{ $title }}</h1>
  <p class="number">Nomor: {{ $number }}</p>
  <p>{{ $intro }}</p>
  <dl>
    <dt>Nama</dt>
    <dd>{{ $name }}</dd>
    @if($nim)
      <dt>NIM</dt>
    <dd>{{ $nim }}</dd>@endif
    @if($prodi)
      <dt>Program Studi</dt>
    <dd>{{ $prodi }}</dd>@endif
    <dt>Keperluan</dt>
    <dd>{{ $purpose }}</dd>
    <dt>{{ $label }}</dt>
    <dd>{{ $detail }}</dd>
  </dl>
  <p>Malang, {{ $issued }}<br><strong>STIKES Malang</strong></p>
</body>

</html>