@props(['title', 'icon', 'tone' => 'soft', 'action' => null])
<div @class([
  'flex flex-wrap items-center gap-2.5 rounded-control border p-3.5',
  'border-transparent bg-baak-head' => $tone === 'soft',
  'border-baak-blue-line bg-baak-blue-wash' => $tone === 'blue',
  'border-baak-success-line bg-baak-success-wash' => $tone === 'green',
  'border-baak-red-line bg-baak-red-wash' => $tone === 'red',
])>
  <x-baak.icon :name="$icon" />
  <div class="min-w-0 flex-1 basis-52 text-note">
    <p class="font-bold">{{ $title }}</p>
    <p class="mt-0.5 break-words text-baak-muted">{{ $slot }}</p>
  </div>
  {{ $action }}
</div>
