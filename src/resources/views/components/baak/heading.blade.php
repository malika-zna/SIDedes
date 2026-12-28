@props(['title', 'description'])
<div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
  <div>
    <h1 class="text-[30px]/[38px] font-bold tracking-[-0.8px] sm:text-[36px]/[43px]">{{ $title }}</h1>
    <p class="mt-1 text-[14px]/[21px] text-baak-muted">{{ $description }}</p>
  </div>
  @if($slot->isNotEmpty())
    <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
  @endif
</div>
