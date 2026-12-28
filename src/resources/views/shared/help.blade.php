{{-- Isi Pusat bantuan. Butuh: $intro, $questions, $guide, $steps, $contacts --}}
<x-baak.heading title="Pusat bantuan" :description="$intro" />

<div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
  <x-baak.card class="overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 px-[18px] py-4">
      <x-baak.section-title title="Pertanyaan umum" description="Pilih pertanyaan untuk melihat jawabannya" />
      <input id="faq-search" type="search" placeholder="Cari pertanyaan" aria-label="Cari pertanyaan"
        class="w-[220px] rounded-[20px] border border-baak-border bg-white px-[13px] py-2.5 text-[13px]/[18px] placeholder:text-baak-muted" />
    </div>
    @foreach($questions as [$question, $answer])
      <details data-faq @if($loop->index < 2) open @endif class="group border-t border-baak-line open:bg-baak-row">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-[18px] py-[15px] text-[14px]/[20px] font-semibold group-open:pb-1.5 [&::-webkit-details-marker]:hidden">
          {{ $question }}
          <x-baak.icon name="chevron-down-15" class="transition-transform group-open:rotate-180" />
        </summary>
        <p class="px-[18px] pb-[15px] text-[13px]/[20px] text-baak-muted">{{ $answer }}</p>
      </details>
    @endforeach
    <p id="faq-empty" hidden class="border-t border-baak-line px-[18px] py-8 text-center text-[13px]/[18px] text-baak-muted">Tidak ada pertanyaan yang cocok</p>
  </x-baak.card>

  <div class="flex flex-col gap-4">
    <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
      <p class="text-[12px]/[16px] font-semibold text-baak-green">Panduan singkat</p>
      <h2 class="text-[17px]/[24px] font-bold">{{ $guide }}</h2>
      @foreach($steps as [$icon, $title, $text])<x-baak.tip :icon="$icon" :title="$title">{{ $text }}</x-baak.tip>@endforeach
    </x-baak.card>
    <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
      <p class="text-[12px]/[16px] font-semibold text-baak-green">Masih butuh bantuan?</p>
      <h2 class="text-[17px]/[24px] font-bold">Hubungi petugas</h2>
      <dl class="flex flex-col gap-[13px]">@foreach($contacts as $label => $value)<x-baak.field :label="$label">{{ $value }}</x-baak.field>@endforeach</dl>
    </x-baak.card>
  </div>
</div>

@push('scripts')
  <script>
    (function () {
      const items = [...document.querySelectorAll('[data-faq]')];
      const empty = document.getElementById('faq-empty');
      document.getElementById('faq-search').addEventListener('input', (event) => {
        const term = event.target.value.trim().toLowerCase();
        items.forEach((item) => { item.hidden = !item.textContent.toLowerCase().includes(term); });
        empty.hidden = items.some((item) => !item.hidden);
      });
    })();
  </script>
@endpush
