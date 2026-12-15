<?php /* expects $values, $errors, $levels, $submitLabel, optional $currentImage */ ?>
<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
  <label for="level_id">Level</label>
  <select id="level_id" name="level_id">
    <option value="">Choose a level</option>
    <?php foreach ($levels as $level): ?>
      <option value="<?= (int) $level['level_id'] ?>"<?= (string) $level['level_id'] === (string) $values['level_id'] ? ' selected' : '' ?>>
        <?= htmlspecialchars($level['level_name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="course_number">Course number (two digits)</label>
  <input type="text" id="course_number" name="course_number" maxlength="2" value="<?= htmlspecialchars($values['course_number']) ?>">

  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="100" value="<?= htmlspecialchars($values['title']) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4"><?= htmlspecialchars($values['description']) ?></textarea>

  <label for="length_weeks">Length (weeks)</label>
  <input type="number" id="length_weeks" name="length_weeks" min="1" max="52" value="<?= htmlspecialchars($values['length_weeks']) ?>">

  <?php if (!empty($currentImage)): ?>
    <p class="form-note">Current image:</p>
    <img class="form-preview" src="<?= htmlspecialchars($currentImage) ?>" alt="">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <label for="image_alt">Image description (alt text)</label>
  <input type="text" id="image_alt" name="image_alt" maxlength="255" value="<?= htmlspecialchars($values['image_alt']) ?>">

  <div class="form-buttons">
    <button type="submit" class="button"><?= htmlspecialchars($submitLabel) ?></button>
    <a href="index.php">Cancel</a>
  </div>
</form>
