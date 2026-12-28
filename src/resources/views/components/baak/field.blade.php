@props(['label'])
<div>
  <dt class="text-[12px]/[17px] font-medium text-baak-muted">{{ $label }}</dt>
  <dd class="mt-[3px] text-[14px]/[20px] font-semibold break-words">{{ $slot }}</dd>
</div>
