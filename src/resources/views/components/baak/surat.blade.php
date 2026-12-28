@props(['doc', 'tag', 'number', 'date', 'signature' => null, 'unit' => null])
{{-- Pratinjau surat. Isinya dari app/Support/LetterTemplate.php, sama dengan isi PDF. --}}
@php
  $table = 'grid grid-cols-[120px_1fr] gap-x-2.5 gap-y-2 rounded-[18px] bg-baak-box px-[13px] py-[11px] text-[12px]/[16px]';
@endphp
<article class="mx-auto flex min-h-[614px] w-full max-w-[460px] flex-col gap-[12px] rounded-sm border border-[#d5e6df] bg-white px-5 py-[26px] text-[12px]/[18px] shadow-[0_4px_14px_#261c361f] sm:px-[35px]">
  <p class="self-start rounded-xl bg-baak-head px-2 py-1 text-[10px]/[14px] font-bold tracking-[0.8px] whitespace-pre-wrap text-baak-green">{{ $tag }}</p>
  <div class="border-b border-[#bfdcd1] pb-3">
    <h2 class="text-[19px]/[27px] font-bold">STIKes Kendedes Malang</h2>
    <p class="mt-0.5 text-[11px]/[16px] text-baak-muted">{{ $unit ?? 'Sekolah Tinggi Ilmu Kesehatan Kendedes Malang' }}</p>
  </div>

  @if($doc->about)
    <dl class="grid grid-cols-[70px_1fr] gap-x-2 text-[12px]/[18px]">
      <dt class="text-baak-muted">Nomor</dt><dd>{{ $number }}</dd>
      <dt class="text-baak-muted">Klasifikasi</dt><dd>-</dd>
      <dt class="text-baak-muted">Lampiran</dt><dd>-</dd>
      <dt class="text-baak-muted">Perihal</dt><dd class="font-semibold">{{ $doc->about }}</dd>
    </dl>
    <p>Kepada<br>Yth. {{ $doc->to }}<br>di Tempat</p>
    <div>
      <p>Menunjuk:</p>
      <ol class="mt-1 list-decimal pl-4">@foreach($doc->basis as $item)<li>{{ $item }}</li>@endforeach</ol>
    </div>
  @else
    <div>
      <h3 class="text-[15px]/[21px] font-bold uppercase">{{ $doc->heading }}</h3>
      <p class="mt-0.5 text-[11px]/[16px] text-baak-muted">Nomor: {{ $number }}</p>
    </div>
  @endif

  @foreach($doc->opening as $text)<p>{{ $text }}</p>@endforeach
  @if($doc->signer_rows)
    <dl class="{{ $table }}">@foreach($doc->signer_rows as $label => $value)<dt class="text-baak-muted">{{ $label }}</dt><dd class="font-semibold break-words">{{ $value }}</dd>@endforeach</dl>
    <p>{{ $doc->middle }}</p>
  @endif
  <dl class="{{ $table }}">@foreach($doc->rows as $label => $value)<dt class="text-baak-muted">{{ $label }}</dt><dd class="font-semibold break-words">{{ $value }}</dd>@endforeach</dl>
  @foreach($doc->body as $text)<p class="break-words whitespace-pre-line">{{ $text }}</p>@endforeach
  @if($doc->family)
    <dl class="{{ $table }}">@foreach($doc->family as $label => $value)<dt class="text-baak-muted">{{ $label }}</dt><dd class="font-semibold break-words">{{ $value }}</dd>@endforeach</dl>
  @endif
  <p>{{ $doc->closing }}</p>

  <div class="mt-auto pt-2">
    <p>Malang, {{ $date }}</p>
    @if($doc->on_behalf)<p>{{ $doc->on_behalf }}</p>@endif
    <p>{{ $doc->signer }}</p>
    <p class="mt-3 text-[11px]/[16px] text-baak-muted">{{ $signature === 'Basah' ? 'Ruang tanda tangan dan stempel' : ($signature === 'Elektronik' ? 'Disahkan secara elektronik' : 'Tanda tangan') }}</p>
    <p class="mt-3 font-semibold">{{ $doc->signer_name ?: '………………………………' }}</p>
    @if($doc->signer_id)<p>NIDN. {{ $doc->signer_id }}</p>@endif
    <p class="mt-3 border-t border-baak-line pt-2 text-[10px]/[14px] text-baak-muted">Tembusan: {{ implode('; ', $doc->copies) }}</p>
  </div>
</article>
