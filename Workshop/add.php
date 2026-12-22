<?php
require_once __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$levels   = fetchLevels($pdo);
$levelIds = array_map(fn($l) => (int) $l['level_id'], $levels);
$errors   = [];
$values   = ['level_id' => '', 'course_number' => '', 'title' => '', 'description' => '', 'length_weeks' => '', 'image_alt' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($values as $key => $_) {
    $values[$key] = trim($_POST[$key] ?? '');
  }

  $errors = validateCourse($pdo, $values, $levelIds);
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
        'INSERT INTO courses (level_id, course_number, title, description, image_path, image_alt, length_weeks)
         VALUES (:level, :number, :title, :description, :image, :alt, :weeks)'
      );
      $stmt->execute([
        'level'       => (int) $values['level_id'],
        'number'      => $values['course_number'],
        'title'       => $values['title'],
        'description' => $values['description'],
        'image'       => $imagePath, // NULL when no file was chosen
        'alt'         => $values['image_alt'] !== '' ? $values['image_alt'] : ($imagePath ? $values['title'] : null),
        'weeks'       => (int) $values['length_weeks'],
      ]);
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      deleteUploadedImage($imagePath);
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}

$pageTitle   = 'Add Course';
$submitLabel = 'Add';
include __DIR__ . '/header.php';
?>
  <main class="form-page">
    <h1>Add Course</h1>
    <?php include __DIR__ . '/course_form.php'; ?>
  </main>
<?php include __DIR__ . '/footer.php'; ?>
