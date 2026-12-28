@props(['icon', 'title', 'tone' => 'soft'])
<div class="flex items-start gap-2.5">
  <span @class(['shrink-0 rounded-control p-2', 'bg-baak-soft' => $tone === 'soft', 'bg-baak-amber' => $tone === 'amber'])><x-baak.icon :name="$icon" /></span>
  <div class="min-w-0">
    <p class="text-body font-semibold">{{ $title }}</p>
    <p class="mt-0.5 text-note text-baak-muted">{{ $slot }}</p>
  </div>
</div>
