{{-- Isian permohonan pegawai. Dipakai halaman Catat permohonan dan Perbaiki permohonan. --}}
@php
  use App\Support\LetterTemplate;
  $needRecipient = collect(LetterTemplate::of('HRD', activeOnly: true))->filter(fn($t) => LetterTemplate::needsRecipient($t->code))->pluck('name')->implode(', ');
  $details = $values->details_data ?? [];
  $detail = in_array($values->detail ?? '', ['-', '—'], true) ? '' : ($values->detail ?? '');
@endphp
<x-baak.section-title title="Data pegawai" description="Isi sesuai data kepegawaian. Data ini tercantum di surat." />
<div class="grid gap-x-4 gap-y-[13px] sm:grid-cols-2">
  <x-baak.input label="Nama pegawai" name="subject" :value="$values->subject ?? ''" placeholder="Nama lengkap dan gelar" maxlength="180" list="employees" data-employee autocomplete="off" hint="Pegawai yang pernah dicatat terisi otomatis" />
  <x-baak.input label="ID pegawai" name="details[employee_id]" :required="false" :value="$details['employee_id'] ?? ''" placeholder="Contoh: PGW-0147" />
  <x-baak.input label="Unit kerja" name="details[unit]" :value="$details['unit'] ?? ''" placeholder="Contoh: Prodi S1 Keperawatan" />
  <x-baak.input label="Jabatan" name="details[position]" :value="$details['position'] ?? ''" placeholder="Contoh: Dosen" />
</div>
<datalist id="employees">
  @foreach($employees as $employee)<option value="{{ $employee->name }}">{{ collect([$employee->employee_id, $employee->position])->filter()->implode(', ') }}</option>@endforeach
</datalist>
@push('scripts')
  <script>
    (function () {
      const employees = @json($employees);
      const field = (name) => document.querySelector(`[name="details[${name}]"]`);
      document.querySelector('[data-employee]').addEventListener('change', (event) => {
        const match = employees.find((employee) => employee.name === event.target.value);
        if (match) ['employee_id', 'unit', 'position'].forEach((name) => { field(name).value = match[name] ?? ''; });
      });
    })();
  </script>
@endpush
<div class="h-px bg-baak-line"></div>
<x-baak.section-title title="Keperluan surat" description="Kolom bertanda * wajib diisi" />
<div class="grid gap-x-4 gap-y-[13px] sm:grid-cols-2">
  <x-baak.input label="Keperluan" name="purpose" :value="$values->purpose ?? ''" placeholder="Contoh: Pembimbing klinik di RSUD Bangil" maxlength="240" />
  <x-baak.input label="Ditujukan kepada" name="recipient" :required="false" :value="$values->recipient ?? ''" placeholder="Contoh: Direktur RSUD Bangil" maxlength="240" :hint="$needRecipient ? 'Wajib untuk ' . $needRecipient : null" />
  <x-baak.input label="Keterangan tambahan" name="detail" :required="false" rows="3" :value="$detail" placeholder="Contoh: tanggal pelaksanaan dan nama pegawai lain yang ikut bertugas" maxlength="2000" />
</div>
