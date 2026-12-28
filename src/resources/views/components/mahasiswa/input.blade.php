@props(['field', 'prefix' => '', 'named' => true])
{{-- Satu kolom formulir dari App\Support\LetterForm. Kolom terkunci memakai ikon gembok. --}}
@php
  $id = "{$prefix}-{$field->name}";
  $invalid = $errors->has($field->key);
  $control = \Illuminate\Support\Arr::toCssClasses([
    'mt-1.5 block w-full border rounded-control px-3 py-3 text-base/5 sm:text-body font-medium placeholder:font-normal placeholder:text-baak-placeholder',
    $field->type === 'textarea' ? 'min-h-[68px]' : 'h-11',
    'bg-baak-lock pr-9 text-baak-lock-ink' => $field->locked,
    'bg-white text-baak-ink' => !$field->locked,
    'appearance-none cursor-pointer pr-9' => $field->type === 'select' && !$field->locked,
    $invalid ? 'border-baak-red-strong' : ($field->locked ? 'border-baak-lock-line' : 'border-baak-field'),
  ]);
@endphp
<div @class(['sm:col-span-2' => $field->type === 'textarea'])>
  <label for="{{ $id }}" class="text-body font-semibold">{{ $field->label }}@if(!$field->locked) *@endif</label>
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
      <x-baak.icon name="chevron-down-15" class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2" />
    @else
      <input id="{{ $id }}" type="{{ $field->type === 'date' ? 'date' : 'text' }}" @if($named && $field->input) name="{{ $field->input }}" @endif
        value="{{ $field->value }}" required @readonly($field->locked) placeholder="{{ $field->placeholder }}" @if($invalid) aria-invalid="true" @endif
        class="{{ $control }}{{ $field->type === 'date' && $field->locked ? ' [&::-webkit-calendar-picker-indicator]:hidden' : '' }}" />
    @endif
    @if($field->locked)
      <x-baak.icon name="lock-muted-15" class="pointer-events-none absolute top-[14.5px] right-3" />
    @endif
  </div>
  @if($invalid)<p class="mt-1 text-note font-medium text-baak-red-ink">Kolom ini belum terisi dengan benar</p>@endif
</div>
