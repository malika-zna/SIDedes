@extends('layouts.hrd', ['breadcrumb' => 'Permohonan pegawai', 'active' => 'queue'])

@section('content')
  @include('shared.publish-confirm', ['role' => 'HRD'])
@endsection
