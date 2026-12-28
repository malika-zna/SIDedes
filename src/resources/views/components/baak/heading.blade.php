@props(['title', 'description'])
<div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
  <div>
    <h1 class="text-page font-bold tracking-[-0.8px]">{{ $title }}</h1>
    <p class="mt-1 text-body text-baak-muted">{{ $description }}</p>
  </div>
  @if($slot->isNotEmpty())
    <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
  @endif
</div>
