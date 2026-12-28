{{-- Bagian formulir satu jenis surat. Butuh: $sections, $prefix, $named --}}
@foreach($sections as $section)
  @php
    $keys = array_column($section->fields, 'key');
    // Ringkasan data otomatis yang tampil saat bagiannya ditutup, misalnya nama dan NIM.
    $brief = collect($section->fields)->take(2)->pluck('value')->implode(', ');
  @endphp
  @if($section->locked)
    {{-- Bagian yang seluruhnya otomatis bisa ditutup. Di HP tertutup sejak awal agar formulir tetap pendek. --}}
    <details open class="group" @if(!$errors->hasAny($keys)) data-collapse-on-phone @endif>
      <summary class="-mx-2 flex cursor-pointer list-none items-center gap-3 rounded-control px-2 py-1.5 hover:bg-baak-row [&::-webkit-details-marker]:hidden">
        <span class="min-w-0 flex-1">
          <span role="heading" aria-level="2" class="block text-title font-bold">{{ $section->title }}</span>
          <span class="mt-0.5 hidden text-body text-baak-muted group-open:block">{{ $section->description }}</span>
          <span class="mt-0.5 block text-body text-baak-muted group-open:hidden">{{ $brief }}</span>
          <span class="mt-1 block text-body font-semibold text-baak-green group-open:hidden">Lihat data lengkap</span>
        </span>
        <x-baak.badge label="Terisi otomatis" icon="lock-muted-15" class="gap-1.5 !bg-baak-lock !text-baak-lock-ink" />
        <x-baak.icon name="chevron-down-15" class="transition-transform group-open:rotate-180" />
      </summary>
      <div class="mt-3 grid gap-x-4 gap-y-3.5 sm:grid-cols-2">
        @foreach($section->fields as $field)
          <x-mahasiswa.input :field="$field" :prefix="$prefix" :named="$named" />
        @endforeach
      </div>
    </details>
  @else
    <fieldset class="flex min-w-0 flex-col gap-3.5">
      <legend class="sr-only">{{ $section->title }}</legend>
      <div>
        <h2 class="text-title font-bold">{{ $section->title }}</h2>
        <p class="mt-0.5 text-body text-baak-muted">{{ $section->fields[0]->locked ? 'Lengkapi kolom bertanda * karena belum ada di profil Anda' : $section->description }}</p>
      </div>
      <div class="grid gap-x-4 gap-y-3.5 sm:grid-cols-2">
        @foreach($section->fields as $field)
          <x-mahasiswa.input :field="$field" :prefix="$prefix" :named="$named" />
        @endforeach
      </div>
    </fieldset>
  @endif
  @if(!$loop->last)<div class="h-px bg-baak-line"></div>@endif
@endforeach

@once
  @push('scripts')
    <script>
      if (window.matchMedia('(max-width: 639px)').matches) {
        document.querySelectorAll('[data-collapse-on-phone]').forEach((section) => { section.open = false; });
      }
    </script>
  @endpush
@endonce
