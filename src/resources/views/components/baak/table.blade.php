@props(['columns', 'minWidth' => '860px', 'empty' => null])
{{-- columns: [label => lebar], lebar null mengisi sisa ruang --}}
<div class="relative overflow-x-auto">
  <table class="w-full table-fixed text-left" style="min-width: {{ $minWidth }}">
    <colgroup>
      @foreach($columns as $width)
        <col @if($width) style="width: {{ $width + ($loop->first || $loop->last ? 24 : 12) }}px" @endif>
      @endforeach
    </colgroup>
    <thead class="bg-baak-head text-[11px]/[16px] text-[#35534a]">
      <tr>
        @foreach($columns as $label => $width)
          <th scope="col" class="px-1.5 py-2.5 font-bold whitespace-nowrap first:pl-[18px] last:pr-[18px]">{{ $label }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody
      class="text-[13px]/[18px] text-baak-muted [&_td]:px-1.5 [&_td:first-child]:pl-[18px] [&_td:last-child]:pr-[18px] [&_tr]:h-[49px] [&_tr]:border-b [&_tr]:border-baak-line [&_tr:hover]:bg-baak-row">
      {{ $slot }}
      @if($empty)
        <tr><td colspan="{{ count($columns) }}" class="py-10 text-center">{{ $empty }}</td></tr>
      @endif
    </tbody>
  </table>
</div>
