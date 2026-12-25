@extends('layouts.sidedes', ['title' => 'Ajukan Surat · SIDedes', 'breadcrumb' => 'Ajukan surat'])

@section('content')
  @php
    $user = auth()->user() ?? ($previewUser ?? null);
    $suratList = [
      'AK' => [
        'name' => 'Surat Aktif Kuliah',
        'short' => 'Bukti bahwa Anda terdaftar sebagai mahasiswa aktif.',
        'desc' => 'Surat resmi yang menerangkan status aktif mahasiswa pada semester berjalan.',
        'example' => 'Beasiswa, administrasi, atau persyaratan kegiatan.',
        'unit' => 'BAAK memverifikasi pengajuan sebelum surat diterbitkan.',
        'purposes' => ['Beasiswa', 'Tunjangan Orang Tua / BPJS', 'Administrasi Kependudukan', 'Lomba / Kegiatan Mahasiswa'],
      ],
      'PP' => [
        'name' => 'Surat Pengantar Praktik',
        'short' => 'Pengantar resmi untuk kegiatan praktik atau magang.',
        'desc' => 'Surat pengantar resmi dari kampus untuk pelaksanaan praktik klinik atau magang.',
        'example' => 'Praktik Klinik Keperawatan, Magang Rumah Sakit / Puskesmas.',
        'unit' => 'BAAK memverifikasi lokasi dan periode praktik sebelum surat terbit.',
        'purposes' => ['Praktik Klinik', 'Magang / PKL', 'Observasi Lapangan'],
      ],
      'SR' => [
        'name' => 'Surat Rekomendasi',
        'short' => 'Rekomendasi akademik untuk keperluan studi atau kegiatan.',
        'desc' => 'Surat rekomendasi resmi institusi untuk program pertukaran, beasiswa, atau kompetisi.',
        'example' => 'Pertukaran Mahasiswa, Beasiswa Unggulan, Delegasi Nasional.',
        'unit' => 'BAAK meninjau kelayakan akademik sebelum menerbitkan surat.',
        'purposes' => ['Beasiswa', 'Pertukaran Mahasiswa', 'Delegasi / Kompetisi'],
      ],
    ];
  @endphp

  <div id="wizard-container" data-step="1" data-selected="AK">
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
            <label data-letter-card="{{ $code }}"
              class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border p-4 transition {{ $code === 'AK' ? 'border-[#a855f7] bg-[#faf5ff]' : 'border-[#e5e7eb] bg-white hover:bg-slate-50' }}">
              <div class="flex items-center gap-3.5">
                <span
                  class="grid size-9 shrink-0 place-items-center rounded-lg {{ $code === 'AK' ? 'bg-[#f3e8ff] text-[#6b21a8]' : 'bg-slate-100 text-[#52525b]' }}">
                  @include('partials.icon', ['name' => 'file', 'size' => 17])
                </span>
                <div>
                  <div class="text-sm font-bold text-[#18181b]">{{ $item['name'] }}</div>
                  <div class="mt-0.5 text-xs text-[#71717a]">{{ $item['short'] }}</div>
                </div>
              </div>
              <input type="radio" name="selected_type" value="{{ $code }}" {{ $code === 'AK' ? 'checked' : '' }}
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
        <h3 id="preview-title" class="mt-1.5 text-base font-bold text-[#18181b]">Surat Aktif Kuliah</h3>
        <p id="preview-desc" class="mt-1.5 text-xs leading-relaxed text-[#71717a]">
          Surat resmi yang menerangkan status aktif mahasiswa pada semester berjalan.
        </p>

        <div class="mt-4 space-y-3.5 border-t border-[#f1f5f9] pt-4">
          <div class="flex items-start gap-2.5">
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#f3e8ff] text-[#6b21a8]">
              @include('partials.icon', ['name' => 'file', 'size' => 14])
            </span>
            <div>
              <div class="text-xs font-semibold text-[#18181b]">Contoh keperluan</div>
              <p id="preview-example" class="mt-0.5 text-xs text-[#71717a]">
                Beasiswa, administrasi, atau persyaratan kegiatan.
              </p>
            </div>
          </div>

          <div class="flex items-start gap-2.5">
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-[#15803d]">
              @include('partials.icon', ['name' => 'shield', 'size' => 14])
            </span>
            <div>
              <div class="text-xs font-semibold text-[#18181b]">Peninjauan oleh BAAK</div>
              <p id="preview-unit" class="mt-0.5 text-xs text-[#71717a]">
                BAAK memverifikasi pengajuan sebelum surat diterbitkan.
              </p>
            </div>
          </div>
        </div>
      </aside>
    </div>

    <!-- STEP 2: FORMULIR PENGAJUAN -->
    <form id="step-2-panel" method="POST" action="{{ route('letters.store') }}"
      class="mt-5 hidden grid-cols-1 items-start gap-5 xl:grid-cols-[minmax(0,1fr)_310px]">
      @csrf
      <input type="hidden" name="category" id="form-category" value="AK" />

      <section class="rounded-xl border border-[#e5e7eb] bg-white p-5 sm:p-6">
        <!-- Data Mahasiswa -->
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h2 class="text-base font-bold text-[#18181b]">Data mahasiswa</h2>
            <p class="mt-0.5 text-xs text-[#71717a]">Data di bawah ini diambil dari profil akademik Anda.</p>
          </div>
          <span
            class="inline-flex items-center gap-1.5 rounded-full bg-[#f3e8ff] px-3 py-1 text-[11px] font-semibold text-[#6b21a8]">
            @include('partials.icon', ['name' => 'shield', 'size' => 12]) Terisi otomatis
          </span>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="block text-xs font-semibold text-[#18181b]">Nama lengkap</label>
            <div
              class="mt-1.5 flex min-h-10 items-center justify-between rounded-lg border border-[#e5e7eb] bg-[#f8fafc] px-3 text-sm text-[#52525b]">
              <span>{{ $user?->name ?? 'Nadia Putri' }}</span>
              @include('partials.icon', ['name' => 'shield', 'size' => 14])
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#18181b]">NIM</label>
            <div
              class="mt-1.5 flex min-h-10 items-center justify-between rounded-lg border border-[#e5e7eb] bg-[#f8fafc] px-3 text-sm text-[#52525b]">
              <span>{{ $user?->nim ?? '23104027' }}</span>
              @include('partials.icon', ['name' => 'shield', 'size' => 14])
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#18181b]">Program studi</label>
            <div
              class="mt-1.5 flex min-h-10 items-center justify-between rounded-lg border border-[#e5e7eb] bg-[#f8fafc] px-3 text-sm text-[#52525b]">
              <span>{{ $user?->prodi ?? 'S1 Keperawatan' }}</span>
              @include('partials.icon', ['name' => 'shield', 'size' => 14])
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#18181b]">Semester</label>
            <div
              class="mt-1.5 flex min-h-10 items-center justify-between rounded-lg border border-[#e5e7eb] bg-[#f8fafc] px-3 text-sm text-[#52525b]">
              <span>{{ $user?->semester ?? '7' }}</span>
              @include('partials.icon', ['name' => 'shield', 'size' => 14])
            </div>
          </div>
        </div>

        <!-- Keperluan Surat -->
        <div class="mt-6 border-t border-[#f1f5f9] pt-6">
          <h2 class="text-base font-bold text-[#18181b]">Keperluan surat</h2>
          <p class="mt-0.5 text-xs text-[#71717a]">Kolom bertanda * wajib diisi.</p>

          <div class="mt-4 space-y-4">
            <div>
              <label for="purpose_category" class="block text-xs font-semibold text-[#18181b]">
                Kategori keperluan <span class="text-red-600">*</span>
              </label>
              <select id="purpose_category" name="purpose_category" required
                class="mt-1.5 min-h-10 w-full rounded-lg border border-[#e5e7eb] bg-white px-3 text-sm text-[#18181b] focus:border-[#6b21a8] focus:outline-none">
                <option value="">Pilih kategori keperluan</option>
                <option value="Beasiswa">Beasiswa</option>
                <option value="Tunjangan Orang Tua / BPJS">Tunjangan Orang Tua / BPJS</option>
                <option value="Praktik Klinik / Magang">Praktik Klinik / Magang</option>
                <option value="Administrasi Lainnya">Administrasi Lainnya</option>
              </select>
            </div>

            <div>
              <label for="recipient" class="block text-xs font-semibold text-[#18181b]">
                Ditujukan kepada <span class="text-red-600">*</span>
              </label>
              <input type="text" id="recipient" name="recipient" required
                placeholder="Contoh: Kepala Bagian Kemahasiswaan / Direktur RSUD"
                class="mt-1.5 min-h-10 w-full rounded-lg border border-[#e5e7eb] bg-white px-3 text-sm text-[#18181b] focus:border-[#6b21a8] focus:outline-none" />
            </div>

            <div>
              <label for="notes" class="block text-xs font-semibold text-[#18181b]">
                Keterangan tambahan (opsional)
              </label>
              <textarea id="notes" name="notes" rows="3"
                placeholder="Tuliskan detail tambahan seperti periode magang atau nama program..."
                class="mt-1.5 w-full rounded-lg border border-[#e5e7eb] bg-white p-3 text-sm text-[#18181b] focus:border-[#6b21a8] focus:outline-none"></textarea>
            </div>
          </div>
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
              <div class="text-xs font-semibold text-[#18181b]">Periksa kembali data</div>
              <p class="mt-0.5 text-xs text-[#71717a]">Pastikan nama, NIM, dan program studi sudah sesuai.</p>
            </div>
          </div>

          <div class="flex items-start gap-2.5">
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-amber-100 text-amber-700">
              @include('partials.icon', ['name' => 'edit', 'size' => 14])
            </span>
            <div>
              <div class="text-xs font-semibold text-[#18181b]">Data akademik tidak sesuai?</div>
              <p class="mt-0.5 text-xs text-[#71717a]">Hubungi BAAK sebelum meneruskan pengajuan.</p>
            </div>
          </div>

          <div class="flex items-start gap-2.5">
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#dcfce7] text-[#15803d]">
              @include('partials.icon', ['name' => 'shield', 'size' => 14])
            </span>
            <div>
              <div class="text-xs font-semibold text-[#18181b]">Tulis tujuan dengan jelas</div>
              <p class="mt-0.5 text-xs text-[#71717a]">Nama instansi atau pihak penerima membantu BAAK menyiapkan surat.</p>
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
      let selectedCode = 'AK';

      document.querySelectorAll('input[name="selected_type"]').forEach((radio) => {
        radio.addEventListener('change', (e) => {
          selectedCode = e.target.value;
          formCategory.value = selectedCode;

          const item = meta[selectedCode];
          if (item) {
            document.getElementById('preview-title').textContent = item.name;
            document.getElementById('preview-desc').textContent = item.desc;
            document.getElementById('preview-example').textContent = item.example;
            document.getElementById('preview-unit').textContent = item.unit;
          }

          document.querySelectorAll('[data-letter-card]').forEach((card) => {
            const active = card.getAttribute('data-letter-card') === selectedCode;
            card.className = `flex cursor-pointer items-center justify-between gap-4 rounded-xl border p-4 transition ${
              active ? 'border-[#a855f7] bg-[#faf5ff]' : 'border-[#e5e7eb] bg-white hover:bg-slate-50'
            }`;
          });
        });
      });

      document.getElementById('btn-to-step-2')?.addEventListener('click', () => {
        step1Panel.classList.add('hidden');
        step2Panel.classList.remove('hidden');
        step2Panel.classList.add('grid');

        pageTitle.textContent = 'Formulir ' + meta[selectedCode].name;
        pageSubtitle.textContent = 'Periksa data akademik dan isi keperluan surat sebelum mengirim pengajuan.';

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
    })();
  </script>
@endsection