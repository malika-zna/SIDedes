@props(['label', 'name', 'value' => '', 'locked' => false, 'required' => true, 'type' => 'text', 'options' => null, 'hint' => null, 'rows' => null, 'wide' => false])
{{-- Kolom formulir. locked = terisi dari profil dan tidak bisa diubah. --}}
@php
  $id = 'f-' . trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-') . '-' . substr(md5($label . $attributes->get('data-scope')), 0, 4);
  $key = str_replace(['[', ']'], ['.', ''], $name);
  $current = $locked ? $value : old($key, $value);
  $error = $locked ? null : $errors->first($key);
  $box = 'mt-1.5 block w-full rounded-[15px] border px-3 py-[9px] text-[14px]/[20px] placeholder:text-[#6b7280] ' . ($error ? 'border-[#c2513f] bg-white' : ($locked ? 'border-[#e0e2e6] bg-baak-box pr-10' : 'border-[#e0e2e6] bg-white'));
@endphp
<div @class(['sm:col-span-2' => $wide || $rows])>
  <label for="{{ $id }}" class="text-[12px]/[17px] font-semibold">{{ $label }}{{ $locked ? '' : ($required ? ' *' : ' (opsional)') }}</label>
  <span class="relative block">
    @if($locked)
      <input id="{{ $id }}" type="text" value="{{ $current }}" readonly class="{{ $box }}" />
      <x-baak.icon name="lock-muted-15" class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2" />
    @elseif($options !== null)
      <select id="{{ $id }}" name="{{ $name }}" @required($required) {{ $attributes->except('data-scope') }} class="{{ $box }} cursor-pointer appearance-none pr-10">
        <option value="">Pilih {{ mb_strtolower($label) }}</option>
        @foreach($options as $key => $option)
          @php $choice = array_is_list($options) ? $option : $key; @endphp
          <option value="{{ $choice }}" @selected((string) $current === (string) $choice)>{{ $option }}</option>
        @endforeach
      </select>
      <x-baak.icon name="chevron-down-15" class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2" />
    @elseif($rows)
      <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) {{ $attributes->except('data-scope') }} class="{{ $box }}">{{ $current }}</textarea>
    @else
      <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" @required($required) {{ $attributes->except('data-scope') }} class="{{ $box }}" />
    @endif
  </span>
  @if($error)
    <p class="mt-1 text-[12px]/[17px] font-medium text-[#9a3b2e]">{{ $error }}</p>
  @elseif($hint)
    <p class="mt-1 text-[12px]/[17px] text-baak-muted">{{ $hint }}</p>
  @endif
</div>
