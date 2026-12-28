@extends('layouts.hrd', ['breadcrumb' => 'Pusat bantuan', 'active' => 'help'])

@section('content')
  @include('shared.help', [
    'intro' => 'Temukan jawaban seputar permohonan, penomoran, dan penerbitan surat kepegawaian',
    'questions' => [
      ['Apa yang perlu diperiksa sebelum surat diterbitkan?', 'Periksa data pegawai, keperluan, dan nama penerima surat. Jika ada yang kosong, pilih Minta revisi dan tulis bagian yang perlu dilengkapi.'],
      ['Bagaimana nomor surat dibuat?', 'Nomor urut dibuat otomatis saat surat diterbitkan, lalu digabung dengan kode jenis surat, bulan, dan tahun. Nomor yang sudah dipakai tidak bisa digunakan lagi.'],
      ['Bagaimana jika penanda tangan sedang tidak di tempat?', 'Tunggu sampai pejabat kembali, atau minta Admin mengaktifkan penanda tangan pengganti di Konfigurasi surat.'],
      ['Bagaimana mencatat permohonan dari pegawai?', 'Buka Permohonan pegawai, pilih Catat permohonan, lalu isi data pegawai dan keperluannya.'],
      ['Bagaimana membuat surat tugas untuk beberapa pegawai?', 'Isi satu nama di kolom Nama pegawai, lalu tulis nama pegawai lainnya di kolom Keterangan tambahan. Semua isinya tampil di surat.'],
      ['Bagaimana memperbaiki surat yang sudah terbit?', 'Surat yang sudah terbit tidak dapat diubah. Catat permohonan baru dengan data yang benar agar surat pengganti mendapat nomor baru.'],
      ['Berapa lama arsip surat disimpan?', 'Lima tahun sejak tanggal terbit. Surat yang masa simpannya hampir habis ditandai di Arsip kepegawaian.'],
    ],
    'guide' => 'Alur kerja HRD',
    'steps' => [
      ['inbox-green-16', 'Tinjau permohonan', 'Cocokkan data pegawai dan keperluannya'],
      ['doc-green-16', 'Tinjau pratinjau surat', 'Pastikan isi template sudah benar'],
      ['send-green-16', 'Terbitkan dan serahkan', 'Surat diunduh pegawai atau diambil di HRD'],
    ],
    'contacts' => ['Akun dan hak akses' => 'Admin SIDedes', 'Gangguan sistem' => 'Tim TI STIKes Kendedes'],
  ])
@endsection
