<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';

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

echo $blade->run('login', [
  'error'         => $error,
  'typedUsername' => trim($_POST['username'] ?? ''),
]);
