@extends('layouts.baak', ['breadcrumb' => 'Antrean verifikasi', 'active' => 'queue'])

@section('content')
  @include('shared.publish-confirm', ['role' => 'BAAK'])
@endsection
