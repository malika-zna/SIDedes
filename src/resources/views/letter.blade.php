{{-- Berkas PDF surat. Isi kalimat ada di app/Support/LetterTemplate.php. --}}
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>{{ $doc->title }}</title>
  <style>
    @page { margin: 40px 62px 100px; }
    body { color: #111; font-family: "DejaVu Serif", serif; font-size: 10.5pt; line-height: 1.4; }
    p { margin: 5px 0; }
    .kop { text-align: center; border-bottom: 3px double #111; padding-bottom: 6px; }
    .kop strong { font-size: 14pt; }
    h1 { font-size: 13pt; margin: 18px 0 0; text-align: center; text-decoration: underline; text-transform: uppercase; }
    .nomor { margin: 2px 0 14px; text-align: center; }
    table { border-collapse: collapse; margin: 4px 0 4px 18px; width: 96%; }
    td { padding: 1px 0; vertical-align: top; }
    .label { width: 178px; white-space: nowrap; }
    .colon { width: 14px; }
    .surat { margin: 18px 0 14px; width: 100%; }
    .surat .label { width: 90px; }
    ol { margin: 4px 0 10px; padding-left: 22px; }
    .ttd { margin-left: 50%; margin-top: 14px; page-break-inside: avoid; }
    .ttd p { margin: 0; }
    .ruang { height: 58px; }
    .sah { height: 50px; font-size: 8.5pt; color: #444; padding-top: 16px; }
    .tembusan { margin-top: 8px; font-size: 9pt; page-break-inside: avoid; }
    .tembusan ol { margin: 2px 0; }
    footer { position: fixed; bottom: -84px; height: 72px; left: 0; right: 0; border-top: 1px solid #888; padding-top: 7px; font-family: "DejaVu Sans", sans-serif; font-size: 7.5pt; line-height: 1.45; }
    footer table { margin: 0; width: 100%; }
    footer td { padding: 0; }
    footer img { width: 62px; height: 62px; }
  </style>
</head>

<body>
  <footer>
    <table>
      <tr>
        <td style="width:74px"><img src="{{ $qr }}" alt="Kode QR validasi surat"></td>
        <td>
          <strong>Validasi surat SIDedes</strong><br>
          Pindai kode QR untuk memeriksa bahwa surat ini terdaftar.<br>
          Kode: {{ $token }}
        </td>
      </tr>
    </table>
  </footer>

  {{-- TODO: ganti dengan kop surat resmi (logo dan alamat) dari STIKes --}}
  <div class="kop"><strong>SEKOLAH TINGGI ILMU KESEHATAN<br>KENDEDES MALANG</strong></div>

  @if($doc->about)
    <table class="surat">
      <tr><td class="label">Nomor</td><td class="colon">:</td><td>{{ $number }}</td></tr>
      <tr><td class="label">Klasifikasi</td><td class="colon">:</td><td>-</td></tr>
      <tr><td class="label">Lampiran</td><td class="colon">:</td><td>-</td></tr>
      <tr><td class="label">Perihal</td><td class="colon">:</td><td><strong>{{ $doc->about }}</strong></td></tr>
    </table>
    <p>Kepada<br>Yth. {{ $doc->to }}<br>di Tempat</p>
    <p style="margin-bottom:0">Menunjuk:</p>
    <ol>@foreach($doc->basis as $item)<li>{{ $item }}</li>@endforeach</ol>
  @else
    <h1>{{ $doc->heading }}</h1>
    <p class="nomor">Nomor: {{ $number }}</p>
  @endif

  @foreach($doc->opening as $text)<p>{{ $text }}</p>@endforeach
  @if($doc->signer_rows)
    <table>@foreach($doc->signer_rows as $label => $value)<tr><td class="label">{{ $label }}</td><td class="colon">:</td><td>{{ $value }}</td></tr>@endforeach</table>
    <p>{{ $doc->middle }}</p>
  @endif
  <table>@foreach($doc->rows as $label => $value)<tr><td class="label">{{ $label }}</td><td class="colon">:</td><td>{{ $value }}</td></tr>@endforeach</table>
  @foreach($doc->body as $text)<p>{!! nl2br(e($text)) !!}</p>@endforeach
  @if($doc->family)
    <table>@foreach($doc->family as $label => $value)<tr><td class="label">{{ $label }}</td><td class="colon">:</td><td>{{ $value }}</td></tr>@endforeach</table>
  @endif
  <p>{{ $doc->closing }}</p>

  <div class="ttd">
    <p>Malang, {{ $issued }}</p>
    @if($doc->on_behalf)<p>{{ $doc->on_behalf }}</p>@endif
    <p>{{ $doc->signer }},</p>
    @if($signature === 'Basah')<div class="ruang"></div>@else<div class="sah">Disahkan secara elektronik melalui SIDedes</div>@endif
    <p><strong>{{ $doc->signer_name ?: '........................................' }}</strong></p>
    @if($doc->signer_id)<p>NIDN. {{ $doc->signer_id }}</p>@endif
  </div>

  <div class="tembusan">Tembusan disampaikan kepada Yth:<ol>@foreach($doc->copies as $copy)<li>{{ $copy }}</li>@endforeach</ol></div>
</body>

</html>
