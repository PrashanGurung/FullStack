@extends('layout')
@section('title', 'Register')

@section('content')
  <main class="form-page">
    <h1>Register</h1>

    @if ($error)
      <p class="errors">{{ $error }}</p>
    @endif

    <form method="post" class="course-form">
      <input type="text" name="username" placeholder="Username" value="{{ $typedUsername }}">
      <input type="password" name="password" placeholder="Password">
      <div class="form-buttons">
        <button type="submit" class="button">Register</button>
        <a href="login.php">Already have an account?</a>
      </div>
    </form>
  </main>
@endsection
