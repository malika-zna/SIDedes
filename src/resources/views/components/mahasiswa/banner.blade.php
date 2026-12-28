@props(['title', 'reference', 'status', 'icon' => 'doc-mint-25', 'plain' => false])
@php [$label, $tone, $badgeIcon] = \App\Support\MahasiswaUi::statusBadge($status); @endphp
<div class="flex flex-wrap items-center gap-[15px] rounded-[28px] bg-baak-green px-[21px] py-[17px] text-white">
  <span @class(['shrink-0 rounded-full', 'bg-[#2f8a6a] p-[11px]' => !$plain, 'p-3.5' => $plain])><x-baak.icon :name="$icon" /></span>
  <div class="min-w-0 flex-1 basis-48">
    <h2 class="text-[22px]/[31px] font-bold">{{ $title }}</h2>
    <p class="mt-1 text-[12px]/[16px] font-semibold text-[#d6f0e6]">{{ $reference }}</p>
  </div>
  <x-baak.badge :label="$label" :tone="$tone" :icon="$plain ? null : $badgeIcon" class="gap-[5px]" />
</div>
