@extends('layouts.baak', ['breadcrumb' => 'Surat terbit', 'active' => 'issued'])

@section('content')
  @include('shared.published', ['role' => 'BAAK'])
@endsection
