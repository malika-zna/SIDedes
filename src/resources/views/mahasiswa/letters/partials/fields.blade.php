{{-- Bagian formulir satu jenis surat. Butuh: $sections, $prefix, $named --}}
@foreach($sections as $section)
  <fieldset class="flex min-w-0 flex-col gap-[13px]">
    <legend class="sr-only">{{ $section->title }}</legend>
    <div class="flex flex-wrap items-center justify-between gap-2">
      <div>
        <h2 class="{{ $loop->first ? 'text-[19px]/[27px]' : 'text-[17px]/[24px]' }} font-bold">{{ $section->title }}</h2>
        <p class="mt-[3px] text-[12px]/[17px] text-baak-muted">{{ $section->locked ? $section->description : ($section->fields[0]->locked ? 'Lengkapi kolom bertanda * karena belum ada di profil Anda' : $section->description) }}</p>
      </div>
      @if($section->locked)
        <x-baak.badge label="Terisi otomatis" icon="lock-muted-15" class="gap-[5px] !bg-[#f3f4f6] !text-[#4b5563]" />
      @endif
    </div>
    <div class="grid gap-x-4 gap-y-[13px] sm:grid-cols-2">
      @foreach($section->fields as $field)
        <x-mahasiswa.input :field="$field" :prefix="$prefix" :named="$named" />
      @endforeach
    </div>
  </fieldset>
  @if(!$loop->last)<div class="h-px bg-baak-line"></div>@endif
@endforeach
