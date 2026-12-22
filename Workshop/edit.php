<?php
require_once __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
  exit('Record not found.');
}

$levels   = fetchLevels($pdo);
$levelIds = array_map(fn($l) => (int) $l['level_id'], $levels);
$errors   = [];
$values   = [
  'level_id'      => (string) $record['level_id'],
  'course_number' => $record['course_number'],
  'title'         => $record['title'],
  'description'   => $record['description'],
  'length_weeks'  => (string) $record['length_weeks'],
  'image_alt'     => $record['image_alt'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($values as $key => $_) {
    $values[$key] = trim($_POST[$key] ?? '');
  }

  $errors = validateCourse($pdo, $values, $levelIds, $id);
  $file   = $_FILES['file'] ?? null;
  $ext    = validateImageUpload($file, $errors);

  $imagePath = null;
  if (!$errors && $ext !== null) {
    $imagePath = saveUploadedImage($file, $ext);
    if ($imagePath === null) {
      $errors[] = 'The image could not be saved.';
    }
  }

  if (!$errors) {
    try {
      $stmt = $pdo->prepare(
        'UPDATE courses
         SET level_id = :level, course_number = :number, title = :title,
             description = :description, length_weeks = :weeks, image_alt = :alt,
             image_path = COALESCE(:image, image_path)
         WHERE course_id = :id'
      );
      $stmt->execute([
        'level'       => (int) $values['level_id'],
        'number'      => $values['course_number'],
        'title'       => $values['title'],
        'description' => $values['description'],
        'weeks'       => (int) $values['length_weeks'],
        'alt'         => $values['image_alt'] !== '' ? $values['image_alt'] : null,
        'image'       => $imagePath, // NULL keeps the current image
        'id'          => $id,
      ]);

      if ($imagePath !== null) {
        deleteUploadedImage($record['image_path']); // remove the old upload (never Assets/)
      }
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      deleteUploadedImage($imagePath);
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}

$pageTitle    = 'Edit Course';
$submitLabel  = 'Save changes';
$currentImage = $record['image_path'];
include __DIR__ . '/header.php';
?>
  <main class="form-page">
    <h1>Edit Course</h1>
    <?php include __DIR__ . '/course_form.php'; ?>
  </main>
<?php include __DIR__ . '/footer.php'; ?>
