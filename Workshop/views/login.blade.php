@extends('layout')
@section('title', 'Login')

@section('content')
  <main class="form-page">
    <h1>Login</h1>

    @if ($error)
      <p class="errors">{{ $error }}</p>
    @endif

    <form method="post" class="course-form">
      <input type="text" name="username" placeholder="Username" value="{{ $typedUsername }}">
      <input type="password" name="password" placeholder="Password">
      <div class="form-buttons">
        <button type="submit" class="button">Login</button>
        <a href="register.php">Create an account</a>
      </div>
    </form>
  </main>
@endsection
