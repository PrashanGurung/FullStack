@extends('layout')
@section('title', 'Add Course')

@section('content')
  <main class="form-page">
    <h1>Add Course</h1>
    @include('partials.course-form', ['submitLabel' => 'Add'])
  </main>
@endsection
