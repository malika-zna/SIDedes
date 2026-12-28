@php $isIssued = request('status') === 'Terbit'; @endphp
@extends('layouts.baak', [
  'breadcrumb' => $isIssued ? 'Surat terbit' : 'Antrean verifikasi',
  'active' => $isIssued ? 'issued' : 'queue',
])

@section('content')
  @include($isIssued ? 'baak.letters.partials.issued' : 'baak.letters.partials.queue')
@endsection
