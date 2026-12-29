  <header class="site-header">
    <nav>
      <a href="index.php" class="logo">Video Editing <span>For Dummies</span></a>
      <ul class="nav-links">
        <li><a href="index.php#about">About</a></li>
        <li><a href="index.php#topics">Topics</a></li>
        <li><a href="index.php#beginner">Beginner</a></li>
        <li><a href="index.php#contact">Contact</a></li>
        @if ($loggedIn)
          <li><a href="add.php">Add Course</a></li>
          <li><a href="logout.php">Logout ({{ $username }})</a></li>
        @else
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        @endif
      </ul>
    </nav>
  </header>
