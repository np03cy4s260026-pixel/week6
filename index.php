<?php
  require_once __DIR__ . '/session_config.php';
  require __DIR__ . '/connect.php';
  require_once 'functions.php';

  // All courses, for the Week 2 features
  $featuredCourses = $pdo->query(
    'SELECT c.course_id, c.title, c.description, c.image, c.alt, c.length_weeks, l.level_name
     FROM courses c
     INNER JOIN levels l ON c.level_id = l.level_id
     ORDER BY c.course_id DESC'
  )->fetchAll();

  // Search, filter and pagination
  $search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
  $filter = is_string($_GET['filter'] ?? null) ? trim($_GET['filter']) : '';
  $page = max(1, (int) ($_GET['page'] ?? 1));
  $perPage = 10;

  $where = [];
  $params = [];
  if ($search !== '') {
    $where[] = 'm.title LIKE :search';
    $params['search'] = '%' . $search . '%';
  }
  if ($filter !== '') {
    $where[] = 'm.level_id = :filter';
    $params['filter'] = $filter;
  }
  $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
  $fromSql = ' FROM courses m INNER JOIN levels l ON m.level_id = l.level_id';

  $count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
  $count->execute($params);
  $totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));
  $page = min($page, $totalPages);

  $stmt = $pdo->prepare(
    'SELECT m.course_id, m.title, m.description, m.image, m.alt, l.level_name'
    . $fromSql . $whereSql . ' ORDER BY m.course_id DESC LIMIT :limit OFFSET :offset'
  );
  foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
  }
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
  $stmt->execute();
  $rows = $stmt->fetchAll();
  $levels = $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);

  require __DIR__ . '/blade.php';
  echo $blade->run('home', compact(
    'rows', 'levels', 'search', 'filter', 'page', 'totalPages',
    'beginnerCourses', 'courseSummaries', 'totalWeeks'
  ));
