<?php

function formatDuration($weeks) {
  return (int) $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
    $courses
  );
}

function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}

/* ---------- Week 4: database helpers ---------- */

// Turn a database row into the same shape the Week 2 functions expect.
function courseFromRow(array $row): array {
  return [
    "id"          => (int) $row["course_id"],
    "number"      => $row["course_number"],
    "title"       => $row["title"],
    "description" => $row["description"],
    "image"       => $row["image_path"],
    "alt"         => $row["image_alt"] ?? "",
    "category"    => ["Level" => $row["level_name"], "Length" => (int) $row["length_weeks"]],
  ];
}

function fetchLevels(PDO $pdo): array {
  return $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();
}

// Validate the course form. $v holds the raw (trimmed) strings. Returns a list of errors.
function validateCourse(PDO $pdo, array $v, array $levelIds, int $ignoreId = 0): array {
  $errors = [];

  if (!in_array(filter_var($v['level_id'], FILTER_VALIDATE_INT), $levelIds, true)) {
    $errors[] = 'Please choose a valid level.';
  }

  if (!preg_match('/^\d{2}$/', $v['course_number'])) {
    $errors[] = 'Course number must be exactly two digits, for example 06.';
  } else {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE course_number = :n AND course_id <> :id');
    $stmt->execute(['n' => $v['course_number'], 'id' => $ignoreId]);
    if ((int) $stmt->fetchColumn() > 0) {
      $errors[] = 'That course number is already used.';
    }
  }

  if ($v['title'] === '' || mb_strlen($v['title']) > 100) {
    $errors[] = 'Title is required and must be 100 characters or fewer.';
  }

  if ($v['description'] === '') {
    $errors[] = 'Description is required.';
  }

  $weeks = filter_var($v['length_weeks'], FILTER_VALIDATE_INT);
  if ($weeks === false || $weeks < 1 || $weeks > 52) {
    $errors[] = 'Length must be a whole number of weeks between 1 and 52.';
  }

  if (mb_strlen($v['image_alt']) > 255) {
    $errors[] = 'Image description must be 255 characters or fewer.';
  }

  return $errors;
}

// Check the uploaded file. Returns the safe extension, or null when no (valid) file.
function validateImageUpload(?array $file, array &$errors): ?string {
  $maxSize = 2 * 1024 * 1024; // 2 MB
  $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

  if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
    return null;
  }
  if ($file['error'] !== UPLOAD_ERR_OK) {
    $errors[] = $file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE
      ? 'File is too large (maximum 2 MB).'
      : 'The upload failed. Please try again.';
    return null;
  }
  if ($file['size'] > $maxSize) {
    $errors[] = 'File is too large (maximum 2 MB).';
    return null;
  }
  $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
  if (!isset($allowed[$mime])) {
    $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
    return null;
  }
  return $allowed[$mime];
}

// Move the file into uploads/ under a random name. Returns the path saved in the DB.
function saveUploadedImage(array $file, string $ext): ?string {
  $name = bin2hex(random_bytes(16)) . '.' . $ext;
  if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
    return null;
  }
  return 'uploads/' . $name;
}

// Delete a file we uploaded. Never touches the original Assets/ images.
function deleteUploadedImage(?string $path): void {
  if ($path && str_starts_with($path, 'uploads/')) {
    $full = __DIR__ . '/uploads/' . basename($path);
    if (is_file($full)) {
      unlink($full);
    }
  }
}
