@php
  use App\Support\BaakUi;

  $active = $active ?? 'dashboard';
  $pending = $pendingInvites ?? 0;
  $portal = [
    'home' => BaakUi::url('/'),
    'help' => BaakUi::url('/help'),
    'section' => 'Administrasi sistem',
    'role' => 'Admin',
    'account' => 'Admin SIDedes',
    'alert' => $pending > 0,
    'notice' => $pending > 0 ? "{$pending} undangan belum diterima" : 'Tidak ada undangan yang tertunda',
    'noticeLink' => ['Tinjau undangan', BaakUi::url('/users', ['tab' => 'undangan'])],
    'menu' => [
      ['dashboard', 'Dasbor', 'grid-18', BaakUi::url('/')],
      ['users', 'Pengguna', 'users-18', BaakUi::url('/users')],
      ['roles', 'Peran & akses', 'shield-18', BaakUi::url('/roles')],
      ['settings', 'Konfigurasi surat', 'doc-18', BaakUi::url('/settings')],
      ['activity', 'Log aktivitas', 'clock-18', BaakUi::url('/activity')],
    ],
  ];
@endphp
@extends('layouts.portal')
