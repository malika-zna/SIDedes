@props(['icon', 'title', 'tone' => 'soft'])
<div class="flex items-start gap-2.5">
  <span @class(['shrink-0 rounded-xl p-2', 'bg-baak-soft' => $tone === 'soft', 'bg-[#fff2d6]' => $tone === 'amber'])><x-baak.icon :name="$icon" /></span>
  <div class="min-w-0">
    <p class="text-[13px]/[18px] font-bold">{{ $title }}</p>
    <p class="mt-[3px] text-[12px]/[17px] text-baak-muted">{{ $slot }}</p>
  </div>
</div>
