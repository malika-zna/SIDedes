@props(['rows', 'noun', 'filteredFrom' => null])
<div class="flex min-h-[51px] flex-wrap items-center justify-between gap-2 px-[18px] py-[9px]">
  <span class="text-[12px]/[17px] font-medium text-baak-muted">
    @if($filteredFrom !== null)
      {{ $rows->total() }} hasil dari {{ $filteredFrom }} {{ $noun }}
    @elseif($rows->total() > 0)
      Menampilkan {{ $rows->firstItem() }}–{{ $rows->lastItem() }} dari {{ $rows->total() }} {{ $noun }}
    @else
      0 {{ $noun }}
    @endif
  </span>
  @if($rows->hasPages())
    <span class="flex gap-2">
      @if(!$rows->onFirstPage())
        <x-baak.button :href="$rows->previousPageUrl()">Sebelumnya</x-baak.button>
      @endif
      @if($rows->hasMorePages())
        <x-baak.button :href="$rows->nextPageUrl()" icon="chevron-green-16">Berikutnya</x-baak.button>
      @endif
    </span>
  @endif
</div>
