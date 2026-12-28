@extends('layouts.admin', ['breadcrumb' => 'Pengguna', 'active' => 'users'])

@section('content')
  @php
    use App\Support\AdminUi;
    use App\Support\BaakUi;

    $isPreview = BaakUi::isPreview();
    $chosen = isset(AdminUi::ROLES[old('role')]) ? old('role') : 'BAAK';
  @endphp

  <x-baak.heading title="Undang pengguna" description="Kirim undangan melalui email dan tentukan peran yang akan diterima pengguna" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="px-[19px] py-[17px]">
      <form method="POST" action="{{ $isPreview ? '#' : route('admin.invitations.store') }}" @if($isPreview) data-preview-form @endif class="flex flex-col gap-4">
        @csrf
        <x-baak.section-title title="Informasi penerima" description="Periksa alamat email dan peran sebelum mengirim undangan" />
        <div class="grid gap-x-3.5 gap-y-[13px] sm:grid-cols-2">
          <x-baak.input label="Nama lengkap" name="name" placeholder="Nama lengkap dan gelar" maxlength="255" />
          <x-baak.input label="Email" name="email" type="email" placeholder="nama@contoh.ac.id" maxlength="255" />
        </div>
        <div class="h-px bg-baak-line"></div>
        <x-baak.section-title title="Tentukan akses" description="Pengguna mendapat akses setelah menerima undangan" />
        <x-baak.input label="Peran awal" name="role" :value="$chosen" :options="AdminUi::roles()" hint="Pilih peran sesuai tanggung jawab pengguna" data-role />
        <div data-student class="grid gap-x-3.5 gap-y-[13px] sm:grid-cols-2" @if($chosen !== 'MAHASISWA') hidden @endif>
          <x-baak.input label="NIM" name="nim" placeholder="Contoh: 23104027" maxlength="48" />
          <x-baak.input label="Program studi" name="prodi" placeholder="Contoh: S1 Keperawatan" maxlength="150" list="programs" />
          <datalist id="programs">@foreach($programs as $program)<option value="{{ $program }}"></option>@endforeach</datalist>
        </div>
        @foreach(AdminUi::ROLES as $key => $role)
          <div data-access="{{ $key }}" @if($key !== $chosen) hidden @endif>
            <x-baak.note :title="'Akses untuk peran ' . $role[0]" icon="shield-green-16">{{ $role[4] }}</x-baak.note>
          </div>
        @endforeach
        <div class="h-px bg-baak-line"></div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <x-baak.button :href="BaakUi::url('/users')">Batal</x-baak.button>
          <x-baak.button type="submit" variant="primary" icon="users-white-16">Kirim undangan</x-baak.button>
        </div>
      </form>
    </x-baak.card>

    <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
      <p class="text-[12px]/[16px] font-semibold text-baak-green">Setelah dikirim</p>
      <div>
        <h2 class="text-[19px]/[27px] font-bold">Cara kerja undangan</h2>
        <p class="mt-1 text-[13px]/[18px] text-baak-muted">Admin dapat memantau undangan dari tab Undangan tertunda</p>
      </div>
      <dl class="flex flex-col gap-[13px]">
        <x-baak.field label="1. Undangan terkirim">Penerima mendapat tautan aktivasi melalui email</x-baak.field>
        <div class="h-px bg-baak-line" role="presentation"></div>
        <x-baak.field label="2. Akun aktif">Akses <span data-role-name>{{ AdminUi::label($chosen) }}</span> berlaku setelah penerima mengaktifkan akun</x-baak.field>
      </dl>
    </x-baak.card>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      const select = document.querySelector('select[data-role]');
      const student = document.querySelector('[data-student]');
      function update() {
        student.hidden = select.value !== 'MAHASISWA';
        student.querySelectorAll('input').forEach((input) => { input.disabled = student.hidden; });
        document.querySelectorAll('[data-access]').forEach((box) => { box.hidden = box.dataset.access !== select.value; });
        document.querySelector('[data-role-name]').textContent = select.value ? select.selectedOptions[0].textContent.trim() : '';
      }
      select.addEventListener('change', update);
      update();
    })();
  </script>
@endpush
