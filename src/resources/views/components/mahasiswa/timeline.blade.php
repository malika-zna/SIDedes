@props(['steps', 'currentLabel' => 'Status saat ini'])
@php
  $tones = [
    'done' => ['border-transparent', 'bg-[#dff4e3]'],
    'next' => ['border-transparent', 'bg-baak-box'],
    'amber' => ['border-[#f3e6c6] bg-[#fff9ec]', 'bg-[#fff2d6]'],
    'blue' => ['border-[#d3e7f7] bg-[#f0f8fe]', 'bg-[#e1f1fd]'],
    'green' => ['border-[#d6ecda] bg-[#eef9f0]', 'bg-[#dff4e3]'],
    'red' => ['border-[#f6d3cc] bg-[#fef5f3]', 'bg-[#fde8e4]'],
  ];
@endphp
<ol class="flex flex-col gap-3.5">
  @foreach($steps as $step)
    @php [$box, $circle] = $tones[$step['tone']]; @endphp
    <li @if($step['current']) aria-current="step" @endif class="flex items-center gap-3 rounded-[22px] border px-2.5 py-[9px] {{ $box }}">
      <span class="shrink-0 rounded-[13px] p-[9px] {{ $circle }}"><x-baak.icon :name="$step['icon']" /></span>
      <div class="min-w-0 flex-1">
        <h3 class="text-[14px]/[20px] font-bold">{{ $step['title'] }}</h3>
        <p class="mt-1 text-[12px]/[17px] text-baak-muted">{{ $step['text'] }}</p>
      </div>
      @if($step['current'])<x-baak.badge :label="$currentLabel" :tone="$step['tone']" />@endif
    </li>
  @endforeach
</ol>
