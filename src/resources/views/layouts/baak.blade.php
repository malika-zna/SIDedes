@php
  use App\Support\BaakUi;

  $active = $active ?? 'queue';
  $pending = $pendingCount ?? $stats['pending'] ?? 0;
  $portal = [
    'home' => BaakUi::url('/'),
    'help' => BaakUi::url('/help'),
    'section' => 'Surat akademik',
    'role' => 'BAAK',
    'account' => 'Petugas BAAK',
    'alert' => $pending > 0,
    'notice' => $pending > 0 ? "{$pending} pengajuan menunggu verifikasi" : 'Tidak ada pengajuan yang menunggu',
    'noticeLink' => ['Buka antrean', BaakUi::url('/letters')],
    'menu' => [
      ['dashboard', 'Dasbor', 'grid-18', BaakUi::url('/')],
      ['queue', 'Antrean verifikasi', 'inbox-18', BaakUi::url('/letters')],
      ['issued', 'Surat terbit', 'send-18', BaakUi::url('/letters', ['status' => 'Terbit'])],
      ['templates', 'Template surat', 'doc-18', BaakUi::url('/templates')],
      ['archive', 'Arsip akademik', 'box-18', BaakUi::url('/archive')],
    ],
  ];
@endphp
@extends('layouts.portal')
