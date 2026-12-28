@props(['title', 'icon', 'tone' => 'soft', 'action' => null])
<div @class([
  'flex flex-wrap items-center gap-[11px] rounded-[18px] border p-3.5',
  'border-transparent bg-baak-head' => $tone === 'soft',
  'border-[#d3e7f7] bg-[#f0f8fe]' => $tone === 'blue',
  'border-[#d6ecda] bg-[#eef9f0]' => $tone === 'green',
  'border-[#f6d3cc] bg-[#fef5f3]' => $tone === 'red',
])>
  <x-baak.icon :name="$icon" />
  <div class="min-w-0 flex-1 basis-52 text-[12px]/[17px]">
    <p class="font-bold">{{ $title }}</p>
    <p class="mt-[3px] break-words text-baak-muted">{{ $slot }}</p>
  </div>
  {{ $action }}
</div>
