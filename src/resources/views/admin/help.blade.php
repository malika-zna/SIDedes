@extends('layouts.admin', ['breadcrumb' => 'Pusat bantuan', 'active' => 'help'])

@section('content')
  @include('shared.help', [
    'intro' => 'Temukan jawaban seputar akun, hak akses, dan konfigurasi persuratan',
    'questions' => [
      ['Bagaimana menambahkan petugas BAAK atau HRD yang baru?', 'Buka Pengguna, pilih Undang pengguna, lalu isi nama, email, dan peran. Akun aktif setelah undangan diterima.'],
      ['Apa yang harus dilakukan saat petugas berganti tugas?', 'Ubah perannya di menu Pengguna agar akses lama langsung berhenti. Perubahan tercatat di Log aktivitas beserta nama pelaku dan alasannya.'],
      ['Bagaimana mengatur penanda tangan pengganti?', 'Buka Konfigurasi surat, pilih Penanda tangan pengganti, isi nama pengganti, lalu centang Pakai pengganti sekarang. Hapus centangnya saat pejabat kembali bertugas.'],
      ['Bagaimana mengubah format nomor surat?', 'Buka Konfigurasi surat, pilih Ubah pada jenis surat, lalu ganti kode nomornya. Surat yang sudah terbit tetap memakai nomor lama.'],
      ['Bagaimana melihat siapa yang mengubah atau menghapus surat?', 'Buka Log aktivitas, lalu pilih jenis Aktivitas surat. Setiap pengajuan, pemeriksaan, penerbitan, dan unduhan tercatat dengan nama pelakunya. Surat tidak bisa dihapus dari SIDedes.'],
      ['Bagaimana memulihkan data dari cadangan?', 'Hubungi Tim TI. Berkas cadangan harian ada di server dan dipulihkan dengan perintah sidedes:restore. Unduh cadangan secara berkala dan simpan di tempat lain.'],
    ],
    'guide' => 'Tugas rutin Admin',
    'steps' => [
      ['users-green-16', 'Periksa undangan tertunda', 'Kirim ulang jika belum diterima'],
      ['shield-green-16', 'Tinjau hak akses', 'Sesuaikan saat petugas berganti'],
      ['clock-green-16', 'Pantau log aktivitas', 'Cari perubahan yang tidak wajar'],
    ],
    'contacts' => ['Gangguan server dan jaringan' => 'Tim TI STIKes Kendedes', 'Aturan surat akademik' => 'Kepala BAAK'],
  ])
@endsection
