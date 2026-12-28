@props(['tag', 'heading', 'reference', 'rows', 'purpose', 'date', 'footnote', 'statement' => 'Mahasiswa tersebut tercatat aktif pada semester berjalan.'])
<article class="mx-auto flex min-h-[614px] w-full max-w-[434px] flex-col gap-[13px] rounded-sm border border-[#d5e6df] bg-white px-[35px] py-[31px] text-[12px]/[18px] shadow-[0_4px_14px_#261c361f]">
  <p class="self-start rounded-badge bg-baak-head px-2 py-1 text-[10px]/[14px] font-bold tracking-[0.8px] whitespace-pre-wrap text-baak-green">{{ $tag }}</p>
  <div>
    <h2 class="text-[19px]/[27px] font-bold">STIKes Kendedes Malang</h2>
    <p class="mt-1 text-[11px]/[16px] text-baak-muted">Bagian Administrasi Akademik dan Kemahasiswaan</p>
  </div>
  <div class="h-px bg-[#bfdcd1]"></div>
  <div>
    <h3 class="text-[15px]/[21px] font-bold uppercase">{{ $heading }}</h3>
    <p class="mt-1 text-[11px]/[16px] text-baak-muted">Referensi pengajuan: {{ $reference }}</p>
  </div>
  <p>Bagian Administrasi Akademik dan Kemahasiswaan STIKes Kendedes Malang menerangkan bahwa:</p>
  <dl class="grid grid-cols-[102px_1fr] gap-x-2.5 gap-y-[9px] rounded-control bg-baak-box px-[13px] py-[11px] text-[12px]/[16px]">
    @foreach($rows as $label => $value)
      <dt class="text-[11px]/[16px] text-baak-muted">{{ $label }}</dt>
      <dd class="font-semibold break-words">{{ $value }}</dd>
    @endforeach
  </dl>
  <p>{{ $statement }} {{ $purpose }}</p>
  <p>Demikian surat keterangan ini dibuat untuk digunakan sebagaimana mestinya.</p>
  <div class="mt-auto">
    <p class="font-semibold">Malang, {{ $date }}</p>
    <p class="mt-1 text-[11px]/[16px] text-baak-muted">Bagian Administrasi Akademik dan Kemahasiswaan</p>
    <p class="mt-2 border-t border-baak-line pt-2 text-[10px]/[14px] text-baak-muted">{{ $footnote }}</p>
  </div>
</article>
