@php
  use App\Support\MahasiswaUi;

  $active = $active ?? 'letters';
  $revision = $stats['revision'] ?? 0;
  $portal = [
    'home' => MahasiswaUi::url('/'),
    'help' => MahasiswaUi::url('/help'),
    'section' => 'Layanan surat',
    'role' => 'Mahasiswa',
    'account' => 'Mahasiswa',
    'alert' => $revision > 0,
    'notice' => $revision > 0 ? "{$revision} pengajuan perlu diperbaiki" : 'Tidak ada pengajuan yang perlu diperbaiki',
    'noticeLink' => ['Buka Pengajuan saya', MahasiswaUi::url('/letters')],
    'error' => $errors->hasAny(['details', 'details.*', 'purpose', 'category']) ? 'Pengajuan belum terkirim. Periksa kembali kolom yang ditandai merah.' : null,
    'menu' => [
      ['dashboard', 'Dasbor', 'grid-18', MahasiswaUi::url('/')],
      ['create', 'Ajukan surat', 'doc-18', MahasiswaUi::url('/letters/create')],
      ['letters', 'Pengajuan saya', 'inbox-18', MahasiswaUi::url('/letters')],
      ['archive', 'Arsip surat', 'box-18', MahasiswaUi::url('/archive')],
    ],
  ];
@endphp
@extends('layouts.portal')
