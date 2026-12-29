@extends('layout')
@section('title', 'Edit Course')

@section('content')
  <main class="form-page">
    <h1>Edit Course</h1>
    @include('partials.course-form', ['submitLabel' => 'Save changes'])
  </main>
@endsection
