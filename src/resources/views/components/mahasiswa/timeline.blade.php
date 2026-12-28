@props(['steps', 'currentLabel' => 'Status saat ini'])
@php
  $tones = [
    'done' => ['border-transparent', 'bg-baak-success'],
    'next' => ['border-transparent', 'bg-baak-box'],
    'amber' => ['border-baak-amber-line bg-baak-amber-wash', 'bg-baak-amber'],
    'blue' => ['border-baak-blue-line bg-baak-blue-wash', 'bg-baak-blue'],
    'green' => ['border-baak-success-line bg-baak-success-wash', 'bg-baak-success'],
    'red' => ['border-baak-red-line bg-baak-red-wash', 'bg-baak-red'],
  ];
@endphp
<ol class="flex flex-col gap-3.5">
  @foreach($steps as $step)
    @php [$box, $circle] = $tones[$step['tone']]; @endphp
    <li @if($step['current']) aria-current="step" @endif class="flex items-center gap-3 rounded-control border px-2.5 py-2 {{ $box }}">
      <span class="shrink-0 rounded-control p-2.5 {{ $circle }}"><x-baak.icon :name="$step['icon']" /></span>
      <div class="min-w-0 flex-1">
        <h3 class="text-body font-semibold">{{ $step['title'] }}</h3>
        <p class="mt-1 text-note text-baak-muted">{{ $step['text'] }}</p>
      </div>
      @if($step['current'])<x-baak.badge :label="$currentLabel" :tone="$step['tone']" />@endif
    </li>
  @endforeach
</ol>
