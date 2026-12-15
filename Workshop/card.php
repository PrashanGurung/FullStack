<?php /* expects $course, $isFeature, $showActions */ ?>
<article class="card<?= !empty($isFeature) ? ' feature' : '' ?>">
  <?php if (!empty($course["image"])): ?>
    <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
  <?php endif; ?>
  <div class="card-body">
    <p class="card-meta"><span><?= htmlspecialchars($course["number"]) ?></span><?= htmlspecialchars($course["title"]) ?></p>
    <p><?= htmlspecialchars($course["description"]) ?></p>
    <p class="card-info"><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?></p>
    <?php if (!empty($showActions)): ?>
      <p class="card-actions">
        <a href="edit.php?id=<?= (int) $course["id"] ?>">Edit</a>
        <a href="delete.php?id=<?= (int) $course["id"] ?>">Delete</a>
      </p>
    <?php endif; ?>
  </div>
</article>
