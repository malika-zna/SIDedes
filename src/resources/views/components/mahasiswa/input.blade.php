@props(['field', 'prefix' => '', 'named' => true])
{{-- Satu kolom formulir dari App\Support\LetterForm. Kolom terkunci memakai ikon gembok. --}}
@php
  $required = empty($field->optional);
  $id = "{$prefix}-{$field->name}";
  $invalid = $errors->has($field->key);
  $control = \Illuminate\Support\Arr::toCssClasses([
    'mt-[5px] block w-full border px-[11px] py-[9px] text-[13px]/[18px] font-medium placeholder:font-normal placeholder:text-[#6b7280]',
    $field->type === 'textarea' ? 'min-h-[58px] rounded-[18px]' : 'h-[38px] rounded-[15px]',
    'bg-[#f3f4f6] pr-9 text-[#4b5563]' => $field->locked,
    'bg-white text-baak-ink' => !$field->locked,
    'appearance-none cursor-pointer pr-9' => $field->type === 'select' && !$field->locked,
    $invalid ? 'border-[#c4513f]' : 'border-[#e0e2e6]',
  ]);
@endphp
<div @class(['sm:col-span-2' => $field->type === 'textarea' || $field->name === 'copies'])>
  <label for="{{ $id }}" class="text-[12px]/[17px] font-semibold">{{ $field->label }}@if(!$field->locked && $required) *@endif</label>
  <div class="relative">
    @if($field->type === 'textarea')
      <textarea id="{{ $id }}" @if($named) name="{{ $field->input }}" @endif rows="2" required @readonly($field->locked) maxlength="500"
        placeholder="{{ $field->placeholder }}" @if($invalid) aria-invalid="true" @endif class="{{ $control }}">{{ $field->value }}</textarea>
    @elseif($field->type === 'select' && !$field->locked)
      <select id="{{ $id }}" @if($named) name="{{ $field->input }}" @endif required @if($invalid) aria-invalid="true" @endif class="{{ $control }}">
        <option value="">Pilih {{ mb_strtolower($field->label) }}</option>
        @foreach($field->options as $option)
          <option value="{{ $option }}" @selected($field->value === $option)>{{ $option }}</option>
        @endforeach
      </select>
      <x-baak.icon name="chevron-down-15" class="pointer-events-none absolute top-1/2 right-[11px] -translate-y-1/2" />
    @else
      <input id="{{ $id }}" type="{{ $field->type === 'date' ? 'date' : 'text' }}" @if($named && $field->input) name="{{ $field->input }}" @endif
        value="{{ $field->value }}" @required($required) @readonly($field->locked) placeholder="{{ $field->placeholder }}" @if($invalid) aria-invalid="true" @endif
        class="{{ $control }}{{ $field->type === 'date' && $field->locked ? ' [&::-webkit-calendar-picker-indicator]:hidden' : '' }}" />
    @endif
    @if($field->locked)
      <x-baak.icon name="lock-muted-15" class="pointer-events-none absolute top-[11.5px] right-[11px]" />
    @endif
  </div>
  @if($invalid)<p class="mt-1 text-[11px]/[16px] font-medium text-[#9a3b2e]">Kolom ini belum terisi dengan benar</p>@endif
</div>
