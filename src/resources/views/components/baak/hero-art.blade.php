{{-- Ilustrasi banner: logo candi SIDedes, bukit, dan surat yang terkirim --}}
<svg viewBox="0 0 640 220" preserveAspectRatio="xMaxYMid slice" fill="none" aria-hidden="true"
  class="pointer-events-none absolute inset-y-0 right-0 [mask-image:linear-gradient(90deg,transparent,#000_22%)] hidden h-full w-[300px] md:block xl:w-[440px] min-[1400px]:w-[500px]">
  <circle cx="455" cy="92" r="74" fill="#fff" opacity=".16" />
  <circle cx="455" cy="92" r="52" fill="#fff" opacity=".2" />
  <path d="M130 220C200 176 260 170 330 180S500 124 640 142V220Z" fill="#2f8a72" opacity=".75" />
  <g transform="translate(365 14) scale(4.3)">
      <path d="M21 1.26L23.31 4.2L21 7.14L18.69 4.2Z" fill="#ffd98a" />
      <g fill="#fff"><rect x="16.8" y="7.98" width="8.4" height="2.31" rx=".84" /><rect x="13.86" y="11.34" width="14.28" height="2.31" rx=".84" /><rect x="10.92" y="14.7" width="20.16" height="2.31" rx=".84" /><rect x="5.88" y="31.29" width="30.24" height="2.52" rx=".84" /><rect x="2.94" y="34.86" width="36.12" height="2.94" rx=".84" /></g>
      <rect x="8.4" y="18.06" width="25.2" height="12.18" rx=".84" fill="#e3f4ec" />
      <path d="M11.1 20.8L21 26.5L30.9 20.8" stroke="#1f6f54" stroke-width="1.5" stroke-linecap="round" />
  </g>
  <path d="M160 220C250 190 320 200 390 194S560 162 640 178V220Z" fill="#17543f" />
  <path d="M176 122C216 60 280 150 352 74" stroke="#fff" stroke-width="2" stroke-dasharray="3 8" stroke-linecap="round" opacity=".65" />
  @foreach(['translate(82 112) rotate(-12) scale(1.15)', 'translate(286 62) rotate(8)', 'translate(566 44) rotate(10) scale(.95)'] as $place)
    <g transform="{{ $place }}"><g class="animate-drift" style="animation-delay: -{{ $loop->index * 1.6 }}s">
      <rect width="40" height="27" rx="3" fill="#fff" />
      <path d="M4 5L20 16L36 5" stroke="#3f9b86" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
    </g></g>
  @endforeach
  <path d="M586 178l14-34 14 34zM606 176l11-26 11 26zM318 190l11-26 11 26z" fill="#3f9b86" />
</svg>
{{-- Di HP cukup logo candi kecil supaya teks tetap lega --}}
<svg viewBox="0 0 42 40" fill="none" aria-hidden="true" class="pointer-events-none absolute top-4 right-4 w-16 md:hidden">
      <path d="M21 1.26L23.31 4.2L21 7.14L18.69 4.2Z" fill="#ffd98a" />
      <g fill="#fff"><rect x="16.8" y="7.98" width="8.4" height="2.31" rx=".84" /><rect x="13.86" y="11.34" width="14.28" height="2.31" rx=".84" /><rect x="10.92" y="14.7" width="20.16" height="2.31" rx=".84" /><rect x="5.88" y="31.29" width="30.24" height="2.52" rx=".84" /><rect x="2.94" y="34.86" width="36.12" height="2.94" rx=".84" /></g>
      <rect x="8.4" y="18.06" width="25.2" height="12.18" rx=".84" fill="#e3f4ec" />
      <path d="M11.1 20.8L21 26.5L30.9 20.8" stroke="#1f6f54" stroke-width="1.5" stroke-linecap="round" />
</svg>
