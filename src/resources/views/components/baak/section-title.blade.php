@props(['title', 'description' => null])
<div>
  <h2 class="text-[19px]/[27px] font-bold">{{ $title }}</h2>
  @if($description)<p class="mt-0.5 text-[13px]/[18px] text-baak-muted">{{ $description }}</p>@endif
</div>
