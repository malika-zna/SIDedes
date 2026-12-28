@extends('layouts.hrd', ['breadcrumb' => 'Template surat', 'active' => 'templates'])

@section('content')
  @include('shared.templates', ['kind' => 'kepegawaian'])
@endsection
