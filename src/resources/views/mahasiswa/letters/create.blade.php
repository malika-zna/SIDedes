@extends('layouts.sidedes', ['title' => 'Ajukan Surat · SIDedes', 'breadcrumb' => 'Ajukan surat'])

@section('content')
  @php
    $user = auth()->user() ?? ($previewUser ?? null);

    // Helper aman untuk membaca kolom profil user (mendukung variasi nama kolom)
    $userVal = function (array $keys, string $default = '') use ($user) {
      if (!$user) {
        return $default;
      }
      foreach ($keys as $key) {
        $val = data_get($user, $key);
        if (filled($val)) {
          return (string) $val;
        }
      }
      return $default;
    };

    // Helper aman untuk membaca data pejabat dari variabel controller atau tabel officials
    $birthPlace = $userVal(['birth_place', 'tempat_lahir']);
    $birthDate = $userVal(['birth_date', 'tanggal_lahir']);
    $formattedBirthDate = $birthDate;
    if ($birthDate !== '') {
      try {
        $formattedBirthDate = \Illuminate\Support\Carbon::parse($birthDate)->translatedFormat('d F Y');
      } catch (\Throwable $e) {
        $formattedBirthDate = $birthDate;
      }
    }

    $ttlFallback = $userVal(['ttl']);
    if ($ttlFallback === '') {
      $ttlFallback = trim(implode(', ', array_filter([$birthPlace, $formattedBirthDate])));
    }

    $activeYearObj = is_array($activeAcademicYear ?? null)
      ? (object) $activeAcademicYear
      : ($activeAcademicYear ?? null);
    $defaultAcademicYear = (string) (
      data_get($activeYearObj, 'label')
      ?: $userVal(['academic_year', 'tahun_akademik', 'angkatan'], '2026/2027')
    );
    $activeAcademicYearId = data_get($activeYearObj, 'id');

    $waket3Obj = is_array($waket3 ?? null) ? (object) $waket3 : ($waket3 ?? null);
    $studentProdi = $userVal(['prodi', 'study_program'], 'S1 Keperawatan');
    $kaprodiObj = is_array($kaprodi ?? null) ? (object) $kaprodi : ($kaprodi ?? null);

    $waket3Data = [
      'name' => (string) data_get($waket3Obj, 'name', 'Ns. Hendra Wijaya, M.Kep.'),
      'nidn_nip' => (string) data_get($waket3Obj, 'nidn_nip', '0715048201'),
      'position' => (string) data_get($waket3Obj, 'position', 'Wakil Ketua III Bidang Kemahasiswaan'),
      'institution' => (string) data_get($waket3Obj, 'institution', 'STIKES Malang'),
    ];

    $kaprodiData = [
      'name' => (string) data_get($kaprodiObj, 'name', 'Dr. Ratna Kusuma, S.Kep., Ns., M.Kep.'),
      'nidn_nip' => (string) data_get($kaprodiObj, 'nidn_nip', '0720097902'),
    ];

    $student = [
      'name' => $userVal(['name', 'nama'], 'Nabila Putri Rahma'),
      'nim' => $userVal(['nim'], '230101045'),
      'gender' => $userVal(['gender', 'jk', 'jenis_kelamin'], 'Perempuan'),
      'ttl' => $ttlFallback,
      'nik' => $userVal(['nik', 'no_ktp', 'ktp']),
      'address' => $userVal(['address', 'alamat']),
      'prodi' => $studentProdi,
      'department' => $userVal(['department', 'jurusan', 'major'], 'Keperawatan'),
      'class_name' => $userVal(['class_name', 'kelas'], '7A'),
      'semester' => $userVal(['semester'], '7'),
      'academic_year' => $defaultAcademicYear,
      'active_date' => $userVal(['active_date', 'tanggal_aktif']),
    ];

    $suratList = [
      'SKA' => [
        'name' => 'Surat Keterangan Alumni',
        'short' => 'Keterangan resmi bahwa mahasiswa telah menyelesaikan studi / alumni.',
        'desc' => 'Surat keterangan alumni yang mencantumkan data lulusan dan pejabat penandatangan Waket III.',
        'example' => 'Pemberkasan kerja, kredensial alumni, atau administrasi lanjutan.',
        'unit' => 'BAAK memverifikasi status kelulusan dan data pejabat sebelum surat diterbitkan.',
        'purposes' => ['Pemberkasan Kerja', 'Administrasi Alumni', 'Verifikasi Instansi'],
      ],
      'PP' => [
        'name' => 'Surat Pengantar Ijin Penelitian',
        'short' => 'Pengantar resmi untuk kegiatan penelitian, praktik, atau magang.',
        'desc' => 'Surat pengantar resmi dari kampus untuk pelaksanaan penelitian atau praktik di instansi tujuan.',
        'example' => 'Penelitian skripsi/KTI, praktik klinik, atau survei lapangan.',
        'unit' => 'BAAK memverifikasi tujuan, bulan pelaksanaan, dan data Kaprodi sebelum surat terbit.',
        'purposes' => ['Penelitian Skripsi / KTI', 'Praktik Klinik / Magang', 'Observasi Lapangan'],
      ],
      'AKT' => [
        'name' => 'Surat Aktif Kuliah (Tunjangan)',
        'short' => 'Keterangan aktif kuliah untuk keperluan tunjangan orang tua / instansi.',
        'desc' => 'Surat aktif kuliah yang dilengkapi data orang tua/wali serta pejabat Waket III.',
        'example' => 'Tunjangan anak PNS/TNI/Polri/BUMN atau administrasi kepegawaian orang tua.',
        'unit' => 'BAAK memverifikasi status semester, kelas, dan data orang tua sebelum surat terbit.',
        'purposes' => ['Tunjangan Pegawai / PNS', 'Tunjangan Orang Tua / Instansi', 'Administrasi BPJS / Keluarga'],
      ],
      'AK' => [
        'name' => 'Surat Aktif Kuliah',
        'short' => 'Bukti bahwa Anda terdaftar sebagai mahasiswa aktif.',
        'desc' => 'Surat resmi yang menerangkan status aktif mahasiswa pada semester dan jurusan berjalan.',
        'example' => 'Beasiswa, administrasi kampus, atau persyaratan kegiatan.',
        'unit' => 'BAAK memverifikasi pengajuan sebelum surat diterbitkan.',
        'purposes' => ['Beasiswa', 'Administrasi Kependudukan', 'Lomba / Kegiatan Mahasiswa'],
      ],
    ];

    $initialCategory = old('category', 'SKA');
    if (!array_key_exists($initialCategory, $suratList)) {
      $initialCategory = 'SKA';
    }
    $initialMeta = $suratList[$initialCategory];

    $lockedInputClass = 'mt-1.5 min-h-10 w-full rounded-lg border border-[#e5e7eb] bg-[#f8fafc] px-3 text-sm text-[#52525b] focus:outline-none';
    $editableInputClass = 'mt-1.5 min-h-10 w-full rounded-lg border border-[#e5e7eb] bg-white px-3 text-sm text-[#18181b] focus:border-[#6b21a8] focus:outline-none';
  @endphp

  <div id="wizard-container" data-step="1" data-selected="{{ $initialCategory }}">
    <!-- Header -->
    <div>
      <p class="text-[11px] font-bold tracking-[.12em] text-[#6b21a8] uppercase">LAYANAN SURAT / PENGAJUAN BARU</p>
      <h1 id="page-title" class="mt-1 text-[28px] leading-tight font-bold tracking-tight text-[#18181b]">Ajukan surat</h1>
      <p id="page-subtitle" class="mt-1 text-sm text-[#71717a]">
        Pilih jenis surat akademik yang sesuai dengan kebutuhan Anda.
      </p>
    </div>

    <!-- Stepper 3 Langkah -->
    <div class="mt-5 grid grid-cols-1 gap-3 rounded-xl border border-[#e5e7eb] bg-white p-4 sm:grid-cols-3">
      <div class="flex items-center gap-3">
        <span id="step-badge-1"
          class="grid size-7 shrink-0 place-items-center rounded-full bg-[#2c1a47] text-xs font-bold text-white">1</span>
        <div>
          <div class="text-xs font-bold text-[#18181b]">Pilih jenis surat</div>
          <div class="text-[11px] text-[#71717a]">Tentukan surat yang dibutuhkan</div>
        </div>
      </div>
      <div class="flex items-center gap-3">
        <span id="step-badge-2"
          class="grid size-7 shrink-0 place-items-center rounded-full bg-slate-100 text-xs font-bold text-[#71717a]">2</span>
        <div>
          <div class="text-xs font-bold text-[#18181b]">Isi formulir</div>
          <div class="text-[11px] text-[#71717a]">Lengkapi data pengajuan</div>
        </div>
      </div>
      <div class="flex items-center gap-3">
        <span id="step-badge-3"
          class="grid size-7 shrink-0 place-items-center rounded-full bg-slate-100 text-xs font-bold text-[#71717a]">3</span>
        <div>
          <div class="text-xs font-bold text-[#18181b]">Konfirmasi</div>
          <div class="text-[11px] text-[#71717a]">Terima nomor pengajuan</div>
        </div>
      </div>
    </div>

    <!-- STEP 1: PILIH JENIS SURAT -->
    <div id="step-1-panel" class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
      <section class="rounded-xl border border-[#e5e7eb] bg-white p-5 sm:p-6">
        <h2 class="text-base font-bold text-[#18181b]">Jenis surat akademik</h2>
        <p class="mt-0.5 text-xs text-[#71717a]">Pilih satu jenis surat untuk melanjutkan.</p>

        <div class="mt-4 space-y-3">
          @foreach ($suratList as $code => $item)
            @php $isSelected = $code === $initialCategory; @endphp
            <label data-letter-card="{{ $code }}"
              class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border p-4 transition {{ $isSelected ? 'border-[#a855f7] bg-[#faf5ff]' : 'border-[#e5e7eb] bg-white hover:bg-slate-50' }}">
              <div class="flex items-center gap-3.5">
                <span
                  class="grid size-9 shrink-0 place-items-center rounded-lg {{ $isSelected ? 'bg-[#f3e8ff] text-[#6b21a8]' : 'bg-slate-100 text-[#52525b]' }}">
                  @include('partials.icon', ['name' => 'file', 'size' => 17])
                </span>
                <div>
                  <div class="text-sm font-bold text-[#18181b]">{{ $item['name'] }}</div>
                  <div class="mt-0.5 text-xs text-[#71717a]">{{ $item['short'] }}</div>
                </div>
              </div>
              <input type="radio" name="selected_type" value="{{ $code }}" {{ $isSelected ? 'checked' : '' }}
                class="size-4 accent-[#6b21a8]" />
            </label>
          @endforeach
        </div>

        <div class="mt-6 flex items-center justify-between border-t border-[#f1f5f9] pt-5">
          <a href="{{ route('dashboard') }}"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
            ← Kembali ke dasbor
          </a>
          <button type="button" id="btn-to-step-2"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
            Lanjut ke formulir →
          </button>
        </div>
      </section>

      <!-- Panel Samping Info Jenis Surat -->
      <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
        <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">JENIS SURAT TERPILIH</p>
        <h3 id="preview-title" class="mt-1.5 text-base font-bold text-[#18181b]">{{ $initialMeta['name'] }}</h3>
        <p id="preview-desc" class="mt-1.5 text-xs leading-relaxed text-[#71717a]">{{ $initialMeta['desc'] }}</p>

        <div class="mt-4 space-y-3.5 border-t border-[#f1f5f9] pt-4">
          <div class="flex items-start gap-2.5">
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#f3e8ff] text-[#6b21a8]">
              @include('partials.icon', ['name' => 'file', 'size' => 14])
            </span>
            <div>
              <div class="text-xs font-semibold text-[#18181b]">Contoh keperluan</div>
              <p id="preview-example" class="mt-0.5 text-xs text-[#71717a]">{{ $initialMeta['example'] }}</p>
            </div>
          </div>

          <div class="flex items-start gap-2.5">
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-[#15803d]">
              @include('partials.icon', ['name' => 'shield', 'size' => 14])
            </span>
            <div>
              <div class="text-xs font-semibold text-[#18181b]">Peninjauan oleh BAAK</div>
              <p id="preview-unit" class="mt-0.5 text-xs text-[#71717a]">{{ $initialMeta['unit'] }}</p>
            </div>
          </div>
        </div>
      </aside>
    </div>

    <!-- STEP 2: FORMULIR PENGAJUAN DINAMIS -->
    <form id="step-2-panel" method="POST" action="{{ route('letters.store') }}"
      class="mt-5 hidden grid-cols-1 items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
      @csrf
      <input type="hidden" name="category" id="form-category" value="{{ $initialCategory }}" />
      @if ($activeAcademicYearId)
        <input type="hidden" name="academic_year_id" value="{{ old('academic_year_id', $activeAcademicYearId) }}" />
      @endif

      <section class="rounded-xl border border-[#e5e7eb] bg-white p-5 sm:p-6">
        <!-- Kategori Keperluan Umum -->
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h2 class="text-base font-bold text-[#18181b]">Informasi pengajuan</h2>
            <p class="mt-0.5 text-xs text-[#71717a]">Identitas mahasiswa, Waket III, dan tahun akademik terisi otomatis.
            </p>
          </div>
          <div class="flex items-center gap-2">
            <span
              class="inline-flex items-center gap-1 rounded-full bg-[#dcfce7] px-2.5 py-1 text-[11px] font-semibold text-[#15803d]">
              @include('partials.icon', ['name' => 'shield', 'size' => 12]) Auto-fill aktif
            </span>
            <span id="active-letter-badge"
              class="inline-flex items-center rounded-full bg-[#f3e8ff] px-3 py-1 text-[11px] font-semibold text-[#6b21a8]">
              {{ $initialMeta['name'] }}
            </span>
          </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="purpose_category" class="block text-xs font-semibold text-[#18181b]">
              Kategori keperluan <span class="text-red-600">*</span>
            </label>
            <select id="purpose_category" name="purpose_category" required data-old-value="{{ old('purpose_category') }}"
              class="{{ $editableInputClass }}">
              <option value="">Pilih kategori keperluan</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#18181b]">Tahun akademik aktif</label>
            <input type="text" value="{{ $defaultAcademicYear }}" readonly class="{{ $lockedInputClass }}" />
          </div>
        </div>

        <!-- 1. SURAT KETERANGAN ALUMNI (SKA) -->
        <div data-type-fields="SKA" class="mt-6 space-y-6 border-t border-[#f1f5f9] pt-6">
          <div>
            <h3 class="text-sm font-bold text-[#18181b]">Data Pejabat (Waket III · Otomatis)</h3>
            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Nama Waket 3</label>
                <input type="text" name="details[waket3_name]"
                  value="{{ old('details.waket3_name', $waket3Data['name']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">NIDN Waket 3</label>
                <input type="text" name="details[waket3_nidn]"
                  value="{{ old('details.waket3_nidn', $waket3Data['nidn_nip']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-sm font-bold text-[#18181b]">Data Alumni / Mahasiswa (Otomatis)</h3>
            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Nama mhs</label>
                <input type="text" name="details[student_name]"
                  value="{{ old('details.student_name', $student['name']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">NIM mhs</label>
                <input type="text" name="details[student_nim]" value="{{ old('details.student_nim', $student['nim']) }}"
                  readonly required class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">JK mhs</label>
                <input type="text" name="details[gender]" value="{{ old('details.gender', $student['gender']) }}" readonly
                  required class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">TTL mhs</label>
                <input type="text" name="details[ttl]" value="{{ old('details.ttl', $student['ttl']) }}"
                  @readonly($student['ttl'] !== '') required placeholder="Contoh: Malang, 17 Agustus 2004"
                  class="{{ $student['ttl'] !== '' ? $lockedInputClass : $editableInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">No KTP mhs</label>
                <input type="text" name="details[nik]" value="{{ old('details.nik', $student['nik']) }}"
                  @readonly($student['nik'] !== '') required placeholder="16 digit NIK"
                  class="{{ $student['nik'] !== '' ? $lockedInputClass : $editableInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Tahun akademik mhs</label>
                <input type="text" name="details[academic_year]"
                  value="{{ old('details.academic_year', $student['academic_year']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-[#18181b]">Alamat mhs</label>
                <textarea name="details[address]" rows="2" @readonly($student['address'] !== '') required
                  placeholder="Alamat lengkap sesuai KTP / domisili"
                  class="mt-1.5 w-full rounded-lg border border-[#e5e7eb] p-3 text-sm focus:outline-none {{ $student['address'] !== '' ? 'bg-[#f8fafc] text-[#52525b]' : 'bg-white text-[#18181b] focus:border-[#6b21a8]' }}">{{ old('details.address', $student['address']) }}</textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. SURAT PENGANTAR IJIN PENELITIAN (PP) -->
        <div data-type-fields="PP" class="mt-6 hidden space-y-6 border-t border-[#f1f5f9] pt-6">
          <div>
            <h3 class="text-sm font-bold text-[#18181b]">Tujuan & Data Mahasiswa</h3>
            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-[#18181b]">Penerima surat <span
                    class="text-red-600">*</span></label>
                <input type="text" name="details[recipient]" value="{{ old('details.recipient') }}" required
                  placeholder="Contoh: Direktur RSUD / Kepala Dinas Kesehatan" class="{{ $editableInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Nama mhs</label>
                <input type="text" name="details[student_name]"
                  value="{{ old('details.student_name', $student['name']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">NIM mhs</label>
                <input type="text" name="details[student_nim]" value="{{ old('details.student_nim', $student['nim']) }}"
                  readonly required class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Prodi mhs</label>
                <input type="text" name="details[prodi]" value="{{ old('details.prodi', $student['prodi']) }}" readonly
                  required class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Tahun ajaran (Otomatis)</label>
                <input type="text" name="details[academic_year]"
                  value="{{ old('details.academic_year', $student['academic_year']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-[#18181b]">Bulan pelaksanaan <span
                    class="text-red-600">*</span></label>
                <input type="text" name="details[execution_month]" value="{{ old('details.execution_month') }}" required
                  placeholder="Contoh: Januari – Februari 2027" class="{{ $editableInputClass }}" />
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-sm font-bold text-[#18181b]">Data Kaprodi (Otomatis)</h3>
            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Nama kaprodi</label>
                <input type="text" name="details[kaprodi_name]"
                  value="{{ old('details.kaprodi_name', $kaprodiData['name']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">NIM / NIP kaprodi</label>
                <input type="text" name="details[kaprodi_nim]"
                  value="{{ old('details.kaprodi_nim', $kaprodiData['nidn_nip']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
            </div>
          </div>
        </div>

        <!-- 3. SURAT AKTIF KULIAH (TUNJANGAN) (AKT) -->
        <div data-type-fields="AKT" class="mt-6 hidden space-y-6 border-t border-[#f1f5f9] pt-6">
          <div>
            <h3 class="text-sm font-bold text-[#18181b]">Data Pejabat (Waket III · Otomatis)</h3>
            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Nama waket 3</label>
                <input type="text" name="details[waket3_name]"
                  value="{{ old('details.waket3_name', $waket3Data['name']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">NIDN waket 3</label>
                <input type="text" name="details[waket3_nidn]"
                  value="{{ old('details.waket3_nidn', $waket3Data['nidn_nip']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Jabatan waket 3</label>
                <input type="text" name="details[waket3_position]"
                  value="{{ old('details.waket3_position', $waket3Data['position']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Instansi waket 3</label>
                <input type="text" name="details[waket3_institution]"
                  value="{{ old('details.waket3_institution', $waket3Data['institution']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-sm font-bold text-[#18181b]">Data Mahasiswa (Otomatis)</h3>
            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Nama mhs</label>
                <input type="text" name="details[student_name]"
                  value="{{ old('details.student_name', $student['name']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">NIM mhs</label>
                <input type="text" name="details[student_nim]" value="{{ old('details.student_nim', $student['nim']) }}"
                  readonly required class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Prodi mhs</label>
                <input type="text" name="details[prodi]" value="{{ old('details.prodi', $student['prodi']) }}" readonly
                  required class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Kelas mhs</label>
                <input type="text" name="details[class_name]"
                  value="{{ old('details.class_name', $student['class_name']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Semester mhs</label>
                <input type="text" name="details[semester]" value="{{ old('details.semester', $student['semester']) }}"
                  readonly required class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Tahun akademik</label>
                <input type="text" name="details[academic_year]"
                  value="{{ old('details.academic_year', $student['academic_year']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-sm font-bold text-[#18181b]">Data Orang Tua / Wali</h3>
            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Nama ortu <span
                    class="text-red-600">*</span></label>
                <input type="text" name="details[parent_name]" value="{{ old('details.parent_name') }}" required
                  class="{{ $editableInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">NIP ortu <span
                    class="text-red-600">*</span></label>
                <input type="text" name="details[parent_nip]" value="{{ old('details.parent_nip') }}" required
                  class="{{ $editableInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Gol/pangkat ortu <span
                    class="text-red-600">*</span></label>
                <input type="text" name="details[parent_rank]" value="{{ old('details.parent_rank') }}" required
                  placeholder="Contoh: III/c - Penata" class="{{ $editableInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Instansi ortu <span
                    class="text-red-600">*</span></label>
                <input type="text" name="details[parent_institution]" value="{{ old('details.parent_institution') }}"
                  required class="{{ $editableInputClass }}" />
              </div>
            </div>
          </div>
        </div>

        <!-- 4. SURAT AKTIF KULIAH (AK) -->
        <div data-type-fields="AK" class="mt-6 hidden space-y-6 border-t border-[#f1f5f9] pt-6">
          <div>
            <h3 class="text-sm font-bold text-[#18181b]">Data Mahasiswa (Otomatis)</h3>
            <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Nama mhs</label>
                <input type="text" name="details[student_name]"
                  value="{{ old('details.student_name', $student['name']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">TTL mhs</label>
                <input type="text" name="details[ttl]" value="{{ old('details.ttl', $student['ttl']) }}"
                  @readonly($student['ttl'] !== '') required placeholder="Contoh: Malang, 17 Agustus 2004"
                  class="{{ $student['ttl'] !== '' ? $lockedInputClass : $editableInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">NIM mhs</label>
                <input type="text" name="details[student_nim]" value="{{ old('details.student_nim', $student['nim']) }}"
                  readonly required class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Prodi mhs</label>
                <input type="text" name="details[prodi]" value="{{ old('details.prodi', $student['prodi']) }}" readonly
                  required class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Jurusan mhs</label>
                <input type="text" name="details[department]"
                  value="{{ old('details.department', $student['department']) }}" readonly required
                  class="{{ $lockedInputClass }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#18181b]">Tanggal aktif kuliah mhs</label>
                <input type="date" name="details[active_date]"
                  value="{{ old('details.active_date', $student['active_date']) }}" @readonly($student['active_date'] !== '') required
                  class="{{ $student['active_date'] !== '' ? $lockedInputClass : $editableInputClass }}" />
              </div>
            </div>
          </div>
        </div>

        <!-- Catatan Tambahan Umum -->
        <div class="mt-6 border-t border-[#f1f5f9] pt-6">
          <label for="notes" class="block text-xs font-semibold text-[#18181b]">Keterangan tambahan (opsional)</label>
          <textarea id="notes" name="notes" rows="3" placeholder="Catatan pendukung untuk verifikator BAAK..."
            class="mt-1.5 w-full rounded-lg border border-[#e5e7eb] bg-white p-3 text-sm text-[#18181b] focus:border-[#6b21a8] focus:outline-none">{{ old('notes') }}</textarea>
        </div>

        <div class="mt-6 flex items-center justify-between border-t border-[#f1f5f9] pt-5">
          <button type="button" id="btn-back-step-1"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-4 text-xs font-semibold text-[#18181b] hover:bg-slate-50">
            ← Kembali
          </button>
          <button type="submit"
            class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#d9f972] px-4 text-xs font-semibold text-[#18181b] hover:bg-[#e3fc92]">
            @include('partials.icon', ['name' => 'check', 'size' => 15]) Kirim pengajuan
          </button>
        </div>
      </section>

      <!-- Panel Samping Sebelum Mengirim -->
      <aside class="rounded-xl border border-[#e5e7eb] bg-white p-5">
        <p class="text-[10px] font-bold tracking-[.12em] text-[#71717a] uppercase">SEBELUM MENGIRIM</p>
        <div class="mt-3.5 space-y-4">
          <div class="flex items-start gap-2.5">
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#f3e8ff] text-[#6b21a8]">
              @include('partials.icon', ['name' => 'help', 'size' => 14])
            </span>
            <div>
              <div class="text-xs font-semibold text-[#18181b]">Identitas & pejabat otomatis</div>
              <p class="mt-0.5 text-xs text-[#71717a]">Data mahasiswa, Waket III, Kaprodi, dan tahun akademik aktif
                diambil otomatis.</p>
            </div>
          </div>
          <div class="flex items-start gap-2.5">
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-amber-100 text-amber-700">
              @include('partials.icon', ['name' => 'edit', 'size' => 14])
            </span>
            <div>
              <div class="text-xs font-semibold text-[#18181b]">Data profil tidak sesuai?</div>
              <p class="mt-0.5 text-xs text-[#71717a]">Hubungi BAAK untuk memperbarui master data mahasiswa atau pejabat.
              </p>
            </div>
          </div>
        </div>
      </aside>
    </form>
  </div>

  <script>
    (function () {
      const meta = @json($suratList);
      const step1Panel = document.getElementById('step-1-panel');
      const step2Panel = document.getElementById('step-2-panel');
      const pageTitle = document.getElementById('page-title');
      const pageSubtitle = document.getElementById('page-subtitle');
      const badge1 = document.getElementById('step-badge-1');
      const badge2 = document.getElementById('step-badge-2');
      const formCategory = document.getElementById('form-category');
      const purposeSelect = document.getElementById('purpose_category');
      const activeBadge = document.getElementById('active-letter-badge');

      let selectedCode = @json($initialCategory);

      function populatePurposes(code) {
        const item = meta[code];
        const savedOld = purposeSelect.dataset.oldValue || '';
        purposeSelect.innerHTML = '<option value="">Pilih kategori keperluan</option>';

        (item?.purposes || []).forEach((purpose) => {
          const opt = document.createElement('option');
          opt.value = purpose;
          opt.textContent = purpose;
          if (savedOld && savedOld === purpose) {
            opt.selected = true;
          }
          purposeSelect.appendChild(opt);
        });
        purposeSelect.dataset.oldValue = '';
      }

      function syncTypeFields(code) {
        formCategory.value = code;
        activeBadge.textContent = meta[code]?.name || code;
        populatePurposes(code);

        document.querySelectorAll('[data-type-fields]').forEach((group) => {
          const isMatch = group.getAttribute('data-type-fields') === code;
          group.classList.toggle('hidden', !isMatch);

          group.querySelectorAll('input, select, textarea').forEach((el) => {
            el.disabled = !isMatch;
          });
        });

        const item = meta[code];
        if (item) {
          document.getElementById('preview-title').textContent = item.name;
          document.getElementById('preview-desc').textContent = item.desc;
          document.getElementById('preview-example').textContent = item.example;
          document.getElementById('preview-unit').textContent = item.unit;
        }

        document.querySelectorAll('[data-letter-card]').forEach((card) => {
          const active = card.getAttribute('data-letter-card') === code;
          card.className = `flex cursor-pointer items-center justify-between gap-4 rounded-xl border p-4 transition ${active ? 'border-[#a855f7] bg-[#faf5ff]' : 'border-[#e5e7eb] bg-white hover:bg-slate-50'
            }`;
        });
      }

      document.querySelectorAll('input[name="selected_type"]').forEach((radio) => {
        radio.addEventListener('change', (e) => {
          selectedCode = e.target.value;
          syncTypeFields(selectedCode);
        });
      });

      document.getElementById('btn-to-step-2')?.addEventListener('click', () => {
        syncTypeFields(selectedCode);
        step1Panel.classList.add('hidden');
        step2Panel.classList.remove('hidden');
        step2Panel.classList.add('grid');

        pageTitle.textContent = 'Formulir ' + meta[selectedCode].name;
        pageSubtitle.textContent = 'Lengkapi data sesuai jenis surat sebelum mengirim pengajuan.';

        badge1.className = 'grid size-7 shrink-0 place-items-center rounded-full bg-[#dcfce7] text-xs font-bold text-[#15803d]';
        badge1.textContent = '✓';
        badge2.className = 'grid size-7 shrink-0 place-items-center rounded-full bg-[#2c1a47] text-xs font-bold text-white';
      });

      document.getElementById('btn-back-step-1')?.addEventListener('click', () => {
        step2Panel.classList.add('hidden');
        step2Panel.classList.remove('grid');
        step1Panel.classList.remove('hidden');

        pageTitle.textContent = 'Ajukan surat';
        pageSubtitle.textContent = 'Pilih jenis surat akademik yang sesuai dengan kebutuhan Anda.';

        badge1.className = 'grid size-7 shrink-0 place-items-center rounded-full bg-[#2c1a47] text-xs font-bold text-white';
        badge1.textContent = '1';
        badge2.className = 'grid size-7 shrink-0 place-items-center rounded-full bg-slate-100 text-xs font-bold text-[#71717a]';
      });

      syncTypeFields(selectedCode);
    })();
  </script>
@endsection