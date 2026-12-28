@props(['name'])
{{-- Ikon asli dari Figma: public/images/baak/{nama}-{ukuran}.svg --}}
<img src="{{ asset("images/baak/{$name}.svg") }}" alt="" {{ $attributes->class('block shrink-0') }} />
