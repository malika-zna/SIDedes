@props(['label', 'title', 'text', 'href', 'button', 'icon', 'done' => null, 'total' => null, 'caption' => null])
{{-- Banner dasbor BAAK, HRD, dan admin. done/total mengisi cincin capaian, atau isi slot untuk mengganti kartu kanan. --}}
@php
  $percent = $total > 0 ? (int) round($done / $total * 100) : 0;
  $length = 2 * M_PI * 40.02;
@endphp
<section class="relative overflow-hidden rounded-[38px] bg-[linear-gradient(90deg,#1a644c_0%,#2f8f78_48%,#8fd0f2_100%)] text-white shadow-[0_18px_36px_-10px_#1f6f543d] xl:h-[200px]">
  <div aria-hidden="true" class="pointer-events-none absolute inset-0 hidden xl:block">
    <img src="{{ asset('images/baak/hero-glow.svg') }}" alt="" class="absolute -top-[300px] -right-[174px] max-w-none" />
    <img src="{{ asset('images/baak/hero-motif.svg') }}" alt="" class="absolute -top-[62px] right-[273px] max-w-none" />
  </div>

  <div class="relative flex max-w-[600px] flex-col items-start gap-1.5 px-[30px] py-6">
    <span class="rounded-xl bg-white/20 px-[11px] py-1 text-[11px]/[16px] font-semibold">{{ $label }}</span>
    <h2 class="text-[24px]/[32px] font-bold tracking-[-0.4px] sm:text-[29px]/[37px]">{{ $title }}</h2>
    <p class="text-[14px]/[20px]">{{ $text }}</p>
    <a href="{{ $href }}"
      class="mt-1.5 inline-flex items-center gap-2 rounded-[20px] bg-white px-[18px] py-[11px] text-[13px]/[18px] font-semibold text-baak-green transition hover:bg-baak-soft">
      <x-baak.icon :name="$icon" />{{ $button }}
    </a>
  </div>

  <div aria-hidden="true" class="absolute top-[107px] right-[278px] hidden h-0 w-[172px] xl:block">
    <div class="relative flex h-[143px] w-[172px] -translate-y-1/2 -rotate-7 flex-col gap-2 rounded-[22px] bg-white/96 p-4 shadow-[0_12px_24px_-8px_#1f6f5440]">
      <span class="flex items-center gap-2"><x-baak.icon name="logo-28" /><i class="h-2 flex-1 rounded-full bg-[#bfe0d1]"></i></span>
      <i class="h-1.5 w-[140px] rounded-full bg-[#e2f1ea]"></i>
      <i class="h-1.5 w-[118px] rounded-full bg-[#d3e9f8]"></i>
      <i class="h-1.5 w-[128px] rounded-full bg-[#e2f1ea]"></i>
      <span class="absolute right-4 bottom-4 rounded-full bg-[linear-gradient(135deg,#1f6f54,#3f9b86)] p-2"><x-baak.icon name="check-white-16" /></span>
    </div>
  </div>

  <div class="relative mx-[30px] mb-6 flex items-center gap-3.5 rounded-[28px] border border-white/90 bg-white/62 px-[18px] py-4 text-baak-ink backdrop-blur-[18px] xl:absolute xl:top-6 xl:right-7 xl:m-0 xl:h-[152px] xl:w-[236px]">
    @if($slot->isNotEmpty())
      {{ $slot }}
    @else
    <div class="relative size-[92px] shrink-0">
      <x-baak.icon name="ring-track-92" />
      <svg class="absolute inset-0 -rotate-90" width="92" height="92" viewBox="0 0 92 92" fill="none" aria-hidden="true">
        <circle cx="46" cy="46" r="40.02" stroke="#1F6F54" stroke-width="11.96" stroke-dasharray="{{ round($length * $percent / 100, 2) }} {{ round($length, 2) }}" />
      </svg>
      <strong class="absolute inset-0 grid place-items-center text-[20px]/[26px] font-bold">{{ $percent }}%</strong>
    </div>
    <div>
      <p class="text-[17px]/[23px] font-bold">{{ $done }} dari {{ $total }}</p>
      <p class="mt-0.5 text-[12px]/[17px] text-baak-menu">{{ $caption }}</p>
    </div>
    @endif
  </div>
</section>
