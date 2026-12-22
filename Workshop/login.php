<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // find the user
  $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
  $stmt->execute([trim($_POST['username'] ?? '')]);
  $user = $stmt->fetch();

  // correct password? then log in
  if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    header('Location: index.php');
    exit;
  }

  $error = 'Incorrect username or password.';
}

$pageTitle = 'Login';
include __DIR__ . '/header.php';
?>
  <main class="form-page">
    <h1>Login</h1>

    <?php if ($error): ?>
      <p class="errors"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" class="course-form">
      <input type="text" name="username" placeholder="Username">
      <input type="password" name="password" placeholder="Password">
      <div class="form-buttons">
        <button type="submit" class="button">Login</button>
        <a href="register.php">Create an account</a>
      </div>
    </form>
  </main>
<?php include __DIR__ . '/footer.php'; ?>
