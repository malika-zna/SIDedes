@props(['columns', 'minWidth' => '860px', 'empty' => null])
@php $tableId = 'table-' . \Illuminate\Support\Str::random(6); @endphp
{{-- columns: [label => lebar], lebar null mengisi sisa ruang. Di HP setiap baris tampil sebagai kartu berlabel. --}}
<style>
  @media (width < 48rem) {
    @foreach(array_keys($columns) as $label)
      #{{ $tableId }} td:not([colspan]):nth-child({{ $loop->iteration }})::before { content: @json($label); }
    @endforeach
  }
</style>
<div class="relative overflow-x-auto">
  <table id="{{ $tableId }}" class="w-full table-fixed text-left max-md:!min-w-0 max-md:block" style="min-width: {{ $minWidth }}">
    <colgroup>
      @foreach($columns as $width)
        <col @if($width) style="width: {{ round($width * 1.12) + ($loop->last ? 40 : ($loop->first ? 24 : 12)) }}px" @endif>
      @endforeach
    </colgroup>
    <thead class="bg-baak-head text-note text-baak-menu max-md:sr-only">
      <tr>
        @foreach($columns as $label => $width)
          <th scope="col" class="px-1.5 py-3 font-semibold whitespace-nowrap first:pl-5 last:pr-5">{{ $label }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody
      @class([
        'text-body text-baak-muted [&_tr]:border-baak-line',
        'md:[&_td]:px-1.5 md:[&_td:first-child]:pl-5 md:[&_td:last-child]:pr-5 md:[&_tr]:h-[52px] md:[&_tr]:border-b md:[&_tr:hover]:bg-baak-row',
        'max-md:block max-md:[&_tr]:block max-md:[&_tr]:border-t max-md:[&_tr]:px-5 max-md:[&_tr]:py-3',
        'max-md:[&_td:not([colspan])]:flex max-md:[&_td:not([colspan])]:items-center max-md:[&_td:not([colspan])]:justify-between max-md:[&_td:not([colspan])]:gap-4 max-md:[&_td:not([colspan])]:py-[5px] max-md:[&_td:not([colspan])]:text-right',
        'max-md:[&_td:not([colspan])]:before:shrink-0 max-md:[&_td:not([colspan])]:before:text-note max-md:[&_td:not([colspan])]:before:font-medium max-md:[&_td:not([colspan])]:before:text-baak-muted',
        'max-md:[&_td[colspan]]:block',
      ])>
      {{ $slot }}
      @if($empty)
        <tr><td colspan="{{ count($columns) }}" class="py-10 text-center">{{ $empty }}</td></tr>
      @endif
    </tbody>
  </table>
</div>
