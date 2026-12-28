@props(['title', 'letter', 'badges', 'icon' => 'doc-white-22', 'plain' => false])
<div class="flex flex-wrap items-center justify-between gap-3 rounded-[28px] bg-baak-green px-[18px] py-[13px] text-white">
  <div class="flex min-w-0 items-center gap-[13px]">
    <span @class(['rounded-[15px] p-2.5', 'bg-[#2f8a6a]' => !$plain])><x-baak.icon :name="$icon" /></span>
    <div class="min-w-0">
      <h2 class="text-[22px]/[31px] font-bold">{{ $title }}</h2>
      <p class="mt-0.5 text-[12px]/[17px] text-[#e2f3ed]">{{ $letter->ref }}, {{ $letter->name }}</p>
    </div>
  </div>
  <div class="flex flex-wrap gap-[13px]">
    @foreach($badges as $badge)<x-baak.badge :label="$badge" />@endforeach
  </div>
</div>
