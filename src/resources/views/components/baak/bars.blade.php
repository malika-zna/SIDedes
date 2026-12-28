@props(['title', 'description', 'totals', 'empty' => 'Belum ada data'])
@php $max = max(1, ...array_values($totals ?: [0])); @endphp
<section class="flex flex-col gap-3.5 rounded-[30px] bg-white px-[21px] py-[15px] shadow-baak-card">
  <div>
    <h2 class="text-[18px]/[25px] font-bold">{{ $title }}</h2>
    <p class="mt-0.5 text-[13px]/[18px] text-baak-muted">{{ $description }}</p>
  </div>
  @forelse($totals as $name => $count)
    <div>
      <p class="flex justify-between gap-2 text-[13px]/[18px] font-medium text-baak-menu">{{ $name }}<strong class="font-bold text-baak-ink">{{ $count }}</strong></p>
      <div class="mt-1.5 h-3 overflow-hidden rounded-full bg-[#e6f2ed]">
        <div class="h-full min-w-3 rounded-full bg-baak-green" style="width: {{ round($count / $max * 100, 1) }}%"></div>
      </div>
    </div>
  @empty
    <p class="text-[13px]/[18px] text-baak-muted">{{ $empty }}</p>
  @endforelse
</section>
