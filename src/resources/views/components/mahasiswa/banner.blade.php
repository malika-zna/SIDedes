@props(['title', 'reference', 'status', 'icon' => 'doc-mint-25', 'plain' => false])
@php [$label, $tone, $badgeIcon] = \App\Support\MahasiswaUi::statusBadge($status); @endphp
<div class="flex flex-wrap items-center gap-3.5 rounded-banner bg-baak-green px-5 py-4 text-white">
  <span @class(['grid size-12 shrink-0 place-items-center rounded-control bg-white/18', 'animate-pop' => $plain])><x-baak.icon :name="$icon" /></span>
  <div class="min-w-0 flex-1 basis-48">
    <h2 class="text-heading font-bold">{{ $title }}</h2>
    <p class="mt-0.5 text-body text-white/90">{{ $reference }}</p>
  </div>
  <x-baak.badge :label="$label" :tone="$tone" :icon="$plain ? null : $badgeIcon" class="gap-1.5" />
</div>
