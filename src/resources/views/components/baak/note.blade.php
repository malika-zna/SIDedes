@props(['title', 'icon', 'tone' => 'green'])
<div @class([
  'flex items-start gap-2.5 rounded-control px-3 py-2.5',
  'bg-baak-blue-wash' => $tone === 'blue',
  'bg-baak-head' => $tone === 'green',
  'bg-baak-success-wash' => $tone === 'success',
])>
  <x-baak.icon :name="$icon" />
  <div class="min-w-0 text-note">
    <p class="font-bold">{{ $title }}</p>
    <p class="mt-0.5 break-words text-baak-muted">{{ $slot }}</p>
  </div>
</div>
