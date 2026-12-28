@props(['tag', 'title', 'text', 'urgent' => false])
{{-- Banner dasbor mahasiswa dan BAAK. Untuk mengganti gaya banner, cukup ubah berkas ini dan hero-art. --}}
<section class="relative overflow-hidden rounded-banner bg-[linear-gradient(100deg,#17543f_0%,#1f6f54_42%,#3f9b86_72%,#9fd8c4_100%)] text-white max-md:bg-[linear-gradient(120deg,#17543f_0%,#1f6f54_60%,#2f8a72_100%)] md:min-h-[220px]">
  <x-baak.hero-art />
  <div class="relative flex flex-col items-start px-5 py-5 md:max-w-[62%] md:p-7 xl:max-w-[580px]">
    <span @class(['rounded-badge px-2 py-1 text-note font-semibold', 'bg-baak-gold text-baak-gold-ink' => $urgent, 'bg-white/18' => !$urgent])>{{ $tag }}</span>
    <h2 class="mt-2 text-hero font-bold tracking-[-0.4px] max-md:pr-16">{{ $title }}</h2>
    <p class="mt-1 text-body">{{ $text }}</p>
    <div class="mt-4 flex flex-wrap items-center gap-x-4.5 gap-y-3 md:mt-5">{{ $slot }}</div>
  </div>
</section>
