@extends('layouts.hrd', ['breadcrumb' => 'Surat terbit', 'active' => 'issued'])

@section('content')
  @include('shared.published', ['role' => 'HRD'])
@endsection
