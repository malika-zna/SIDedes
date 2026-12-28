@props(['label'])
<div>
  <dt class="text-note font-medium text-baak-muted">{{ $label }}</dt>
  <dd class="mt-0.5 text-body font-semibold break-words">{{ $slot }}</dd>
</div>
