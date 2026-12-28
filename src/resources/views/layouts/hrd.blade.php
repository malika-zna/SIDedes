@php
  use App\Support\BaakUi;

  $active = $active ?? 'queue';
  $pending = $pendingCount ?? $stats['pending'] ?? 0;
  $portal = [
    'home' => BaakUi::url('/'),
    'help' => BaakUi::url('/help'),
    'section' => 'Surat kepegawaian',
    'role' => 'HRD',
    'account' => 'Petugas HRD',
    'alert' => $pending > 0,
    'notice' => $pending > 0 ? "{$pending} permohonan menunggu tinjauan" : 'Tidak ada permohonan yang menunggu',
    'noticeLink' => ['Buka permohonan', BaakUi::url('/letters')],
    'menu' => [
      ['dashboard', 'Dasbor', 'grid-18', BaakUi::url('/')],
      ['queue', 'Permohonan pegawai', 'inbox-18', BaakUi::url('/letters')],
      ['issued', 'Surat terbit', 'send-18', BaakUi::url('/letters', ['status' => 'Terbit'])],
      ['templates', 'Template surat', 'doc-18', BaakUi::url('/templates')],
      ['archive', 'Arsip kepegawaian', 'box-18', BaakUi::url('/archive')],
    ],
  ];
@endphp
@extends('layouts.portal')
