<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username === '' || $password === '') {
    $error = 'Please fill in all fields.';
  } else {
    // username already taken?
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute([$username]);

    if ($stmt->fetch()) {
      $error = 'That username is already taken.';
    } else {
      // store only the hash, never the plain password
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
      $stmt->execute([$username, $hash]);
      header('Location: login.php');
      exit;
    }
  }
}

$pageTitle = 'Register';
include __DIR__ . '/header.php';
?>
  <main class="form-page">
    <h1>Register</h1>

    <?php if ($error): ?>
      <p class="errors"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" class="course-form">
      <input type="text" name="username" placeholder="Username">
      <input type="password" name="password" placeholder="Password">
      <div class="form-buttons">
        <button type="submit" class="button">Register</button>
        <a href="login.php">Already have an account?</a>
      </div>
    </form>
  </main>
<?php include __DIR__ . '/footer.php'; ?>