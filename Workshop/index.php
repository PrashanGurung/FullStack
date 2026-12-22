<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

/* ---------- search, filter, pagination (Topics section) ---------- */
$levels   = fetchLevels($pdo);
$levelIds = array_map(fn($l) => (int) $l['level_id'], $levels);

$search  = trim($_GET['q'] ?? '');
$filter  = filter_var($_GET['filter'] ?? '', FILTER_VALIDATE_INT);
$filter  = in_array($filter, $levelIds, true) ? $filter : 0;
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10; // courses per page

$where  = [];
$params = [];

if ($search !== '') {
  $where[] = 'c.title LIKE :search';
  $params['search'] = '%' . addcslashes($search, '%_\\') . '%';
}
if ($filter !== 0) {
  $where[] = 'c.level_id = :filter';
  $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM courses c JOIN levels l ON c.level_id = l.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

$sql = 'SELECT c.course_id, c.course_number, c.title, c.description, c.image_path,
               c.image_alt, c.length_weeks, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_number ASC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$featuredCourses = array_map('courseFromRow', $stmt->fetchAll());

/* ---------- all courses (Beginner section + sidebar) ---------- */
$allRows = $pdo->query(
  'SELECT c.course_id, c.course_number, c.title, c.description, c.image_path,
          c.image_alt, c.length_weeks, l.level_name
   FROM courses c JOIN levels l ON c.level_id = l.level_id
   ORDER BY c.course_number ASC'
)->fetchAll();
$allCourses = array_map('courseFromRow', $allRows);

$beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks      = getTotalWeeks($allCourses);

$pageTitle = 'Video Editing For Dummies';
include __DIR__ . '/header.php';
?>

  <main>
    <div class="content">

      <section class="hero">
        <figure>
          <video controls poster="Assets/Image.jpg">
            <source src="Assets/Video.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <figcaption>Intro: what you will learn</figcaption>
        </figure>
        <div class="hero-text">
          <p class="eyebrow">Beginner Guide</p>
          <h1>Video Editing For Dummies</h1>
          <p>Learn how to turn raw footage into a finished video, one simple step at a time.</p>
          <a href="#topics" class="button">Start Learning</a>
        </div>
      </section>

      <section class="gallery-section" id="topics">
        <h2>Topics</h2>

        <form method="get" action="index.php#topics" class="search-form">
          <input type="search" name="q" placeholder="Search courses" aria-label="Search courses"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter" aria-label="Filter by level">
            <option value="">All levels</option>
            <?php foreach ($levels as $level): ?>
              <option value="<?= (int) $level['level_id'] ?>"<?= $filter === (int) $level['level_id'] ? ' selected' : '' ?>>
                <?= htmlspecialchars($level['level_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="button">Search</button>
          <a href="index.php#topics">Reset</a>
        </form>

        <div class="gallery">
          <?php if (!$featuredCourses): ?>
            <p>No records found.</p>
          <?php endif; ?>
          <?php foreach ($featuredCourses as $index => $course): ?>
            <?php $isFeature = ($index === 0 && $page === 1); $showActions = isset($_SESSION['user_id']); ?>
            <?php include __DIR__ . '/card.php'; ?>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <nav class="pagination" aria-label="Pages">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <?php
                $linkParams = ['page' => $i];
                if ($search !== '') { $linkParams['q'] = $search; }
                if ($filter !== 0)  { $linkParams['filter'] = $filter; }
                $url = 'index.php?' . http_build_query($linkParams) . '#topics';
              ?>
              <a href="<?= htmlspecialchars($url) ?>"<?= $i === $page ? ' class="current" aria-current="page"' : '' ?>><?= $i ?></a>
            <?php endfor; ?>
          </nav>
        <?php endif; ?>
      </section>

      <section class="gallery-section" id="beginner">
        <h2>Beginner Courses</h2>

        <div class="gallery">
          <?php if (!$beginnerCourses): ?>
            <p>No records found.</p>
          <?php endif; ?>
          <?php foreach ($beginnerCourses as $course): ?>
            <?php $isFeature = false; $showActions = false; ?>
            <?php include __DIR__ . '/card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>

    </div>

    <aside id="about">
      <h2>Getting Started</h2>

      <figure>
        <img src="Assets/Figure.png" alt="Full editing window of a free video editor with preview, project bin and timeline">
        <figcaption>A video editing window. Image: Kdenlive team, Wikimedia Commons (CC BY 3.0)</figcaption>
      </figure>
      <audio controls>
        <source src="Assets/Audio.mp3" type="audio/mpeg">
        Your browser does not support the audio tag.
      </audio>

      <p>Listen to a short audio guide with tips for your first edit.</p>

      <h3>Course at a Glance</h3>
      <ul class="glance-list">
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="total-time">Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>

      <h3>Free Software</h3>
      <ul class="tag-list">
        <li>DaVinci Resolve</li>
        <li>CapCut</li>
        <li>Shotcut</li>
        <li>Kdenlive</li>
      </ul>

      <h3>Practice Projects</h3>
      <dl class="meta-list">
        <dt>Project 1</dt>
        <dd>Edit a 30-second clip from your phone and add background music.</dd>
        <dt>Project 2</dt>
        <dd>Make a short slideshow video with text and transitions.</dd>
      </dl>
    </aside>

  </main>

<?php include __DIR__ . '/footer.php'; ?>
