<?php
require_once __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, image_path FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
  exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
    $del->execute(['id' => $id]);

    deleteUploadedImage($record['image_path']); // after the DELETE; skips Assets/

    header('Location: index.php');
    exit;
  } catch (PDOException $e) {
    error_log($e->getMessage());
    $error = $e->getCode() === '23000'
      ? 'This course still has resources attached. Remove them first.'
      : 'This record could not be deleted.';
  }
}

echo $blade->run('delete', [
  'title' => $record['title'],
  'error' => $error,
]);
