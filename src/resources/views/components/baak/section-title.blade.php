@props(['title', 'description' => null])
<div>
  <h2 class="text-title font-bold">{{ $title }}</h2>
  @if($description)<p class="mt-0.5 text-body text-baak-muted">{{ $description }}</p>@endif
</div>
