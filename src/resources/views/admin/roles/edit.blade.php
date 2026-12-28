@extends('layouts.admin', ['breadcrumb' => 'Peran & akses', 'active' => 'roles'])

@section('content')
  @php
    use App\Support\AdminUi;
    use App\Support\BaakUi;

    $isPreview = BaakUi::isPreview();
    $self = !$isPreview && auth()->id() === $target->id;
    $options = array_diff_key(AdminUi::roles(), [$target->role => 1]);
    $chosen = isset($options[old('role', $draft['role'] ?? '')]) ? old('role', $draft['role'] ?? '') : '';
  @endphp

  <x-baak.heading title="Ubah peran pengguna" description="Pilih peran baru dan tinjau akses yang berubah sebelum menyimpan" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="px-[19px] py-[17px]">
      <form method="POST" action="{{ $isPreview ? '#' : route('admin.roles.review', $target) }}" @if($isPreview) data-preview-form @endif class="flex flex-col gap-4">
        @csrf
        <x-baak.section-title title="Penugasan peran" :description="'Perubahan ini berlaku hanya untuk akun ' . $target->name" />
        @if($self)
          <x-baak.note title="Ini akun Anda sendiri" icon="shield-amber-16" tone="amber">Peran sendiri tidak bisa diubah, supaya selalu ada Admin yang bisa masuk. Minta Admin lain melakukannya.</x-baak.note>
        @else
          <div class="grid gap-x-3.5 gap-y-[13px] sm:grid-cols-2">
            <x-baak.input label="Peran saat ini" name="current" :value="AdminUi::label($target->role)" locked />
            <x-baak.input label="Peran baru" name="role" :value="$chosen" :options="$options" data-role />
            <x-baak.input label="Alasan perubahan" name="reason" :value="$draft['reason'] ?? ''" wide placeholder="Contoh: berpindah tugas ke unit akademik" maxlength="240" />
          </div>
          <div class="h-px bg-baak-line"></div>
          <div class="grid gap-3.5 sm:grid-cols-2">
            <div class="rounded-[22px] border border-[#f3e6c6] bg-[#fff9ec] px-[19px] py-4">
              <p class="text-[12px]/[17px] font-bold text-[#7c4a05]">Akses dicabut</p>
              <p class="mt-1.5 text-[16px]/[23px] font-bold">{{ AdminUi::label($target->role) }}</p>
              <p class="mt-1 text-[12px]/[17px] text-baak-muted">{{ AdminUi::ROLES[$target->role][4] }}</p>
            </div>
            @foreach($options as $key => $label)
              <div data-access="{{ $key }}" @if($key !== $chosen) hidden @endif class="rounded-[22px] border border-[#d6ecda] bg-[#eef9f0] px-[19px] py-4">
                <p class="text-[12px]/[17px] font-bold text-[#24633a]">Akses diberikan</p>
                <p class="mt-1.5 text-[16px]/[23px] font-bold">{{ $label }}</p>
                <p class="mt-1 text-[12px]/[17px] text-baak-muted">{{ AdminUi::ROLES[$key][4] }}</p>
              </div>
            @endforeach
            <div data-access="" @if($chosen !== '') hidden @endif class="rounded-[22px] border border-baak-border bg-baak-box px-[19px] py-4">
              <p class="text-[12px]/[17px] font-bold text-baak-menu">Akses diberikan</p>
              <p class="mt-1.5 text-[12px]/[17px] text-baak-muted">Pilih peran baru untuk melihat aksesnya</p>
            </div>
          </div>
        @endif
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button :href="BaakUi::url('/users')">Batal</x-baak.button>
          @unless($self)<x-baak.button type="submit" variant="primary" icon="chevron-white-16">Tinjau perubahan</x-baak.button>@endunless
        </div>
      </form>
    </x-baak.card>
    <x-baak.account :user="$target" />
  </div>
@endsection

@push('scripts')
  <script>
    document.querySelector('select[data-role]')?.addEventListener('change', (event) => {
      document.querySelectorAll('[data-access]').forEach((box) => { box.hidden = box.dataset.access !== event.target.value; });
    });
  </script>
@endpush
