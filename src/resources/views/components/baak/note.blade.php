@props(['title', 'icon', 'tone' => 'green'])
<div @class([
  'flex items-start gap-2.5 rounded-[18px] px-3 py-2.5',
  'bg-[#f0f8fe]' => $tone === 'blue',
  'bg-baak-head' => $tone === 'green',
  'bg-[#eef9f0]' => $tone === 'success',
  'bg-[#fff9ec]' => $tone === 'amber',
])>
  <x-baak.icon :name="$icon" />
  <div class="min-w-0 text-[12px]/[17px]">
    <p class="font-bold">{{ $title }}</p>
    <p class="mt-[3px] break-words text-baak-muted">{{ $slot }}</p>
  </div>
</div>
