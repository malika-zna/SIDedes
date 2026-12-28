@props(['rows', 'noun', 'filteredFrom' => null])
<div class="flex min-h-[51px] flex-wrap items-center justify-between gap-2 px-5 py-2">
  <span class="text-note font-medium text-baak-muted">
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
        <x-baak.button :href="$rows->nextPageUrl()" icon-end="chevron-green-16">Berikutnya</x-baak.button>
      @endif
    </span>
  @endif
</div>
