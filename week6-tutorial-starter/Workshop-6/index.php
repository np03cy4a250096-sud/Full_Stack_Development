<?php

require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';

// Logged-in username
$username = $_SESSION['username'] ?? '';

// Search value
$search = trim($_GET['search'] ?? '');

// Selected level
$selectedLevel = trim($_GET['level'] ?? '');

// Get available course levels
$levelStmt = $pdo->prepare(
    'SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID'
);

$levelStmt->execute();
$levels = $levelStmt->fetchAll();

// Check selected level is valid
$validLevelIDs = array_column($levels, 'LevelID');

if (!in_array($selectedLevel, $validLevelIDs)) {
    $selectedLevel = '';
}

// Pagination settings
$limit = 10;
$page = max(1, (int)($_GET['page'] ?? 1));

// Build SQL conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'Course.CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($selectedLevel !== '') {
    $where[] = 'Course.LevelID = :level';
    $params['level'] = $selectedLevel;
}

$whereSQL = '';

if (!empty($where)) {
    $whereSQL = ' WHERE ' . implode(' AND ', $where);
}

// Count matching courses
$countSQL = '
    SELECT COUNT(*)
    FROM Course
    LEFT JOIN Category
        ON Course.CategoryID = Category.CategoryID
    LEFT JOIN CourseLevel
        ON Course.LevelID = CourseLevel.LevelID
' . $whereSQL;

$countStmt = $pdo->prepare($countSQL);

foreach ($params as $key => $value) {
    $countStmt->bindValue(':' . $key, $value);
}

$countStmt->execute();

$totalCourses = (int)$countStmt->fetchColumn();

// Calculate total pages
$totalPages = max(1, (int)ceil($totalCourses / $limit));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $limit;

// Get matching courses
$sql = '
    SELECT
        Course.CourseID,
        Course.CourseTitle,
        Course.Description,
        Course.ImageURL,
        Course.ImageAlt,
        Course.Price,
        Course.DurationWeeks,
        Category.CategoryName,
        CourseLevel.LevelName
    FROM Course
    LEFT JOIN Category
        ON Course.CategoryID = Category.CategoryID
    LEFT JOIN CourseLevel
        ON Course.LevelID = CourseLevel.LevelID
' . $whereSQL . '
    ORDER BY Course.CourseID DESC
    LIMIT :limit OFFSET :offset
';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$courseDetails = $stmt->fetchAll();

// Prepare course images
foreach ($courseDetails as &$course) {

    $imageValue = $course['ImageURL'] ?? '';
    $course['imageSrc'] = '';

    if ($imageValue !== '') {

        if (filter_var($imageValue, FILTER_VALIDATE_URL)) {

            $course['imageSrc'] = $imageValue;

        } else {

            $imageFilename = basename($imageValue);

            $course['imageSrc'] =
                'uploads/' . rawurlencode($imageFilename);
        }
    }
}

unset($course);

// Parameters for pagination links
$paginationParams = [
    'search' => $search,
    'level' => $selectedLevel
];

// Display Blade view
echo $blade->run('index', [
    'username' => $username,
    'search' => $search,
    'selectedLevel' => $selectedLevel,
    'levels' => $levels,
    'totalCourses' => $totalCourses,
    'totalPages' => $totalPages,
    'page' => $page,
    'courseDetails' => $courseDetails,
    'paginationParams' => $paginationParams
]);
