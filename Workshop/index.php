<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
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

// page number => link, keeping the search and filter
$pageLinks = [];
if ($totalPages > 1) {
  for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') { $linkParams['q'] = $search; }
    if ($filter !== 0)  { $linkParams['filter'] = $filter; }
    $pageLinks[$i] = 'index.php?' . http_build_query($linkParams) . '#topics';
  }
}

echo $blade->run('index', compact(
  'levels', 'search', 'filter', 'page', 'pageLinks',
  'featuredCourses', 'beginnerCourses', 'courseSummaries', 'totalWeeks'
));
