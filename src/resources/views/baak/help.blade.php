@extends('layouts.baak', ['breadcrumb' => 'Pusat bantuan', 'active' => 'help'])

@section('content')
  @php
    $questions = [
      ['Bagaimana nomor surat dibuat?', 'Nomor urut dibuat otomatis saat surat diterbitkan, lalu digabung dengan kode jenis surat, bulan, dan tahun. Nomor yang sudah dipakai terkunci sehingga tidak bisa dobel atau terlompat.'],
      ['Apa yang dilakukan jika penanda tangan sedang cuti?', 'Surat ditunggu sampai pejabat kembali atau dialihkan ke penanda tangan pengganti yang sudah diatur Admin. Mahasiswa menerima kabar jika surat membutuhkan waktu lebih dari 2 hari.'],
      // Jawaban di bawah ini belum ada di desain dan perlu disetujui BAAK.
      ['Bagaimana jika mahasiswa datang langsung ke loket?', 'Arahkan mahasiswa untuk mengajukan surat lewat akun SIDedes agar datanya terisi otomatis dan pengajuannya masuk ke antrean verifikasi.'],
      ['Bagaimana mencatat surat yang sudah diambil?', 'Buka menu Surat terbit, lalu cari nomor surat atau nama pemohon. Status penyerahan tampil pada kolom Penyerahan.'],
      ['Bagaimana memperbaiki surat yang sudah terbit?', 'Surat yang sudah terbit tidak dapat diubah. Minta mahasiswa membuat pengajuan baru dengan data yang benar agar surat pengganti mendapat nomor baru.'],
      ['Bagaimana melayani mahasiswa RPL dan alumni di luar kota?', 'Pengajuan dilakukan secara daring melalui SIDedes. Setelah terbit, surat elektronik dapat diunduh tanpa datang ke kampus.'],
      ['Siapa saja yang bisa mengubah template surat?', 'Template akademik dikelola oleh petugas BAAK. Hubungi Admin SIDedes jika Anda membutuhkan perubahan hak akses.'],
    ];
    $steps = [
      ['inbox-green-16', 'Periksa pengajuan', 'Cocokkan data, tujuan surat, dan tanggal'],
      ['doc-green-16', 'Tinjau pratinjau surat', 'Pastikan isi template sudah benar'],
      ['send-green-16', 'Terbitkan dan serahkan', 'Surat diunduh mahasiswa atau diambil di loket'],
    ];
  @endphp

  <x-baak.heading title="Pusat bantuan" description="Temukan jawaban seputar verifikasi, penomoran, dan penerbitan surat akademik" />

  <div class="grid items-start gap-4 grid-cols-1 xl:grid-cols-[minmax(0,1fr)_312px]">
    <x-baak.card class="overflow-hidden">
      <div class="flex flex-wrap items-center justify-between gap-3 px-[18px] py-4">
        <x-baak.section-title title="Pertanyaan umum" description="Pilih pertanyaan untuk melihat jawabannya" />
        <input id="faq-search" type="search" placeholder="Cari pertanyaan" aria-label="Cari pertanyaan"
          class="w-[220px] rounded-[20px] border border-baak-border bg-white px-[13px] py-2.5 text-[13px]/[18px] placeholder:text-baak-muted" />
      </div>
      @foreach($questions as [$question, $answer])
        <details data-faq @if($loop->index < 2) open @endif class="group border-t border-baak-line open:bg-baak-row">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-[18px] py-[15px] text-[14px]/[20px] font-semibold group-open:pb-1.5 [&::-webkit-details-marker]:hidden">
            {{ $question }}
            <x-baak.icon name="chevron-down-15" class="transition-transform group-open:rotate-180" />
          </summary>
          <p class="px-[18px] pb-[15px] text-[13px]/[20px] text-baak-muted">{{ $answer }}</p>
        </details>
      @endforeach
      <p id="faq-empty" hidden class="border-t border-baak-line px-[18px] py-8 text-center text-[13px]/[18px] text-baak-muted">Tidak ada pertanyaan yang cocok</p>
    </x-baak.card>

    <div class="flex flex-col gap-4">
      <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
        <p class="text-[12px]/[16px] font-semibold text-baak-green">Panduan singkat</p>
        <h2 class="text-[17px]/[24px] font-bold">Alur kerja BAAK</h2>
        <ol class="flex flex-col gap-[13px]">
          @foreach($steps as [$icon, $title, $description])
            <li class="flex items-start gap-2.5">
              <span class="shrink-0 rounded-[11px] bg-baak-soft p-[7px]"><x-baak.icon :name="$icon" /></span>
              <div>
                <p class="text-[13px]/[18px] font-semibold">{{ $title }}</p>
                <p class="mt-0.5 text-[12px]/[17px] text-baak-muted">{{ $description }}</p>
              </div>
            </li>
          @endforeach
        </ol>
      </x-baak.card>
      <x-baak.card class="flex flex-col gap-[13px] px-[19px] py-[17px]">
        <p class="text-[12px]/[16px] font-semibold text-baak-green">Masih butuh bantuan?</p>
        <h2 class="text-[17px]/[24px] font-bold">Hubungi petugas</h2>
        <dl class="flex flex-col gap-[13px]">
          <x-baak.field label="Akun dan hak akses">Admin SIDedes</x-baak.field>
          <x-baak.field label="Gangguan sistem">Tim TI STIKes Kendedes</x-baak.field>
        </dl>
      </x-baak.card>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      const items = [...document.querySelectorAll('[data-faq]')];
      const empty = document.getElementById('faq-empty');
      document.getElementById('faq-search').addEventListener('input', (event) => {
        const term = event.target.value.trim().toLowerCase();
        items.forEach((item) => { item.hidden = !item.textContent.toLowerCase().includes(term); });
        empty.hidden = items.some((item) => !item.hidden);
      });
    })();
  </script>
@endpush
