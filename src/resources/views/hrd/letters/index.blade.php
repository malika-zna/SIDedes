@php $isIssued = request('status') === 'Terbit'; @endphp
@extends('layouts.hrd', [
  'breadcrumb' => $isIssued ? 'Surat terbit' : 'Permohonan pegawai',
  'active' => $isIssued ? 'issued' : 'queue',
])

@section('content')
  @include($isIssued ? 'hrd.letters.partials.issued' : 'hrd.letters.partials.queue')
@endsection
