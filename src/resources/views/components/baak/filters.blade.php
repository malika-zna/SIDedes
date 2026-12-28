@props(['search', 'options' => [], 'optionName' => null, 'optionLabel' => null, 'width' => '192px'])
{{-- Pencarian dan pilihan periode. Filter lain di URL ikut dipertahankan. --}}
<form method="GET" action="{{ request()->url() }}" class="flex flex-wrap items-center gap-2 max-sm:w-full" role="search">
  @foreach(request()->except(['q', 'page', $optionName ?? 'q']) as $key => $value)
    @if(is_string($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
  @endforeach
  <input type="search" name="q" value="{{ is_string(request('q')) ? request('q') : '' }}" placeholder="{{ $search }}" aria-label="{{ $search }}"
    style="width: {{ $width }}"
    class="min-h-11 max-w-full rounded-control border border-baak-field bg-white px-3 py-2 text-base/5 max-sm:!w-full sm:min-h-10 sm:text-body font-medium text-baak-ink placeholder:text-baak-muted" />
  @if($optionName)
    <span class="relative inline-flex">
      <x-baak.icon name="calendar-15" class="pointer-events-none absolute top-1/2 left-[13px] -translate-y-1/2" />
      <select name="{{ $optionName }}" aria-label="{{ $optionLabel }}" onchange="this.form.submit()"
        class="cursor-pointer appearance-none min-h-11 rounded-control border border-baak-field bg-white py-2 pr-[13px] pl-[35px] text-body sm:min-h-10 font-medium text-baak-muted">
        <option value="">{{ $optionLabel }}</option>
        @foreach($options as $value => $label)
          <option value="{{ $value }}" @selected((string) request($optionName) === (string) $value)>{{ $label }}</option>
        @endforeach
      </select>
    </span>
  @endif
</form>
