@props(['icon', 'title', 'tone' => 'bg-baak-soft'])
<div class="flex items-start gap-2.5">
  <span class="shrink-0 rounded-[11px] p-2 {{ $tone }}"><x-baak.icon :name="$icon" /></span>
  <div class="min-w-0">
    <p class="text-[13px]/[18px] font-semibold">{{ $title }}</p>
    <p class="mt-0.5 text-[12px]/[17px] text-baak-muted">{{ $slot }}</p>
  </div>
</div>
