@props(['href', 'title', 'caption', 'status', 'date'])
{{-- Satu baris surat pada dasbor mahasiswa dan BAAK --}}
<li class="border-b border-baak-line last:border-0">
  <a href="{{ $href }}" class="-mx-2 flex min-h-14 items-center gap-3 rounded-control px-2 py-2 hover:bg-baak-row">
    <span class="shrink-0 rounded-control bg-baak-tile p-2.5"><x-baak.icon :name="\App\Support\BaakUi::typeIcon($title)" /></span>
    <span class="min-w-0 flex-1">
      <span class="block text-body font-semibold sm:truncate">{{ $title }}</span>
      <span class="block truncate text-note text-baak-muted">{{ $caption }}</span>
    </span>
    <span class="shrink-0 sm:w-[104px]"><x-baak.badge :label="$status" /></span>
    <span class="hidden w-[52px] shrink-0 text-body text-baak-muted sm:block">{{ $date }}</span>
    <x-baak.icon name="chevron-gray-14" class="max-sm:hidden" />
  </a>
</li>
