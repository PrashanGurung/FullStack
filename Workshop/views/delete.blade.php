@extends('layout')
@section('title', 'Delete Course')

@section('content')
  <main class="form-page">
    <h1>Delete Course</h1>

    @if ($error)
      <p class="errors">{{ $error }}</p>
    @endif

    <p>Are you sure you want to delete <strong>{{ $title }}</strong>?</p>

    <form method="post" class="form-buttons">
      <button type="submit" class="button">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </main>
@endsection
