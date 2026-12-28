@props(['title', 'letter', 'badges', 'icon' => 'doc-white-22', 'plain' => false])
<div class="flex flex-wrap items-center justify-between gap-3 rounded-banner bg-baak-green px-5 py-4 text-white">
  <div class="flex min-w-0 items-center gap-3.5">
    <span @class(['grid size-12 shrink-0 place-items-center rounded-control bg-white/18', 'animate-pop' => $plain])><x-baak.icon :name="$icon" /></span>
    <div class="min-w-0">
      <h2 class="text-heading font-bold">{{ $title }}</h2>
      <p class="mt-0.5 text-body text-white/90">{{ $letter->ref }}, {{ $letter->name }}</p>
    </div>
  </div>
  <div class="flex flex-wrap gap-3.5">
    @foreach($badges as $badge)<x-baak.badge :label="$badge" />@endforeach
  </div>
</div>
