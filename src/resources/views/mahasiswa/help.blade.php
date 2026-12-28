@extends('layouts.mahasiswa', ['breadcrumb' => 'Pusat bantuan', 'active' => 'help'])

@section('content')
  @php
    $questions = [
      ['Berapa lama surat saya selesai?', 'Biasanya 1–2 hari kerja setelah pengajuan lengkap. Bisa lebih lama jika penanda tangan sedang tidak di tempat. Pantau perkembangannya di Pengajuan saya.'],
      ['Kapan harus mengajukan Surat Pengantar Ijin Penelitian?', 'Ajukan sebelum turun ke lapangan agar tanggal surat sesuai dengan jadwal penelitian. Tanyakan juga ke pembimbing instansi mana saja yang perlu menerima surat atau tembusan.'],
      // Jawaban di bawah ini belum ada di desain dan perlu disetujui BAAK.
      ['Bagaimana jika instansi meminta tanda tangan basah?', 'Tulis kebutuhan tersebut pada kolom Keterangan tambahan saat mengajukan surat, lalu hubungi loket BAAK untuk pengambilannya.'],
      ['Bagaimana memperbaiki data yang salah?', 'Jika status pengajuan Perlu revisi, buka pengajuan tersebut lalu pilih Perbaiki pengajuan. Jika data profil yang salah, hubungi BAAK sebelum mengajukan surat.'],
      ['Saya mahasiswa RPL atau sedang di luar kota, apakah bisa mengajukan?', 'Bisa. Pengajuan dilakukan secara daring dan surat yang sudah terbit dapat diunduh dalam format PDF tanpa datang ke kampus.'],
      ['Apakah surat lama bisa diunduh lagi?', 'Bisa. Semua surat yang sudah terbit tersimpan di Arsip surat dan dapat diunduh kembali kapan saja.'],
      ['Saya sudah lulus dan butuh surat alumni, apa yang harus dipilih?', 'Pilih Surat Keterangan Alumni pada halaman Ajukan surat. BAAK akan memeriksa status kelulusan Anda sebelum surat diterbitkan.'],
    ];
    $steps = [
      ['doc-green-16', 'Pilih jenis surat', 'Sesuaikan dengan kebutuhan Anda'],
      ['edit-green-16', 'Lengkapi formulir', 'Periksa data otomatis dan isi kolom bertanda *'],
      ['download-green-16', 'Unduh surat', 'Pantau statusnya di Pengajuan saya'],
    ];
  @endphp

  <x-baak.heading title="Pusat bantuan" description="Temukan jawaban seputar pengajuan, status, dan pengambilan surat" />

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
        <h2 class="text-[17px]/[24px] font-bold">Cara mengajukan surat</h2>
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
          <x-baak.field label="Pertanyaan tentang surat">Loket BAAK</x-baak.field>
          <x-baak.field label="Kendala akun atau web">Tim TI STIKes Kendedes</x-baak.field>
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
