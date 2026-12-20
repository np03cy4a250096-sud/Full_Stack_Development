<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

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

// Parameters for pagination links
$paginationParams = [
    'search' => $search,
    'level' => $selectedLevel
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rovlix Online Education</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">

    <nav>

        <a href="#" class="logo">Rovlix <span></span></a>

        <a href="#home">Home</a>

        <a href="#about">About</a>

        <a href="#courses">Courses</a>

        <a href="add.php">Add Course</a>

    </nav>

    <!-- Week 5 Login and Register -->

    <?php if (isset($_SESSION['user_id'])): ?>

        <span>
            Welcome,
            <?= htmlspecialchars($_SESSION['username']) ?>
        </span>

        <a href="logout.php" class="LoginButton">Logout</a>

    <?php else: ?>

        <a href="login.php" class="LoginButton">Login</a>

        <a href="register.php" class="LoginButton">Register</a>

    <?php endif; ?>

</header>

<main>

    <!-- Hero Section -->

    <section class="hero" id="home">

        <div class="hero-content">

            <p class="small-title">
                Better Learning Future With Us
            </p>

            <h1>
                Committed To<br>
                Learn Excellence<br>
                In Education
            </h1>

            <p class="description">
                Discover the possibilities of online education
                and unlock your true potential.
                Expand your mind with online education.
            </p>

            <a href="#courses" class="primary-btn">
                Get Started From Today.
            </a>

        </div>

        <figure class="hero-image">

            <img
                src="https://media.istockphoto.com/id/2030273730/photo/happy-post-graduate-student-smiling-at-the-library.jpg?s=612x612&w=0&k=20&c=PSCLJZxJJb6XuWzMUeTMRRtX3liLl-TjZmg_ncQVN4g="
                alt="Smiling Student Holding Books"
            >

            <figcaption>
                Learn today, succeed tomorrow!
            </figcaption>

        </figure>

    </section>


    <!-- About / Categories Section -->

    <section class="topic" id="about">

        <p class="section-label">Course Categories</p>

        <h2>Popular Topics To Learn</h2>

        <div class="topic-container">

            <article class="topic-card">

                <div class="topic-icon">Tree</div>

                <h3>Lifestyle</h3>

                <p>
                    Enhance yourself for a more peaceful lifestyle.
                </p>

            </article>

            <article class="topic-card">

                <div class="topic-icon">Motivation</div>

                <h3>Motivation</h3>

                <p>
                    Keep moving forward to reach your ultimate goals.
                </p>

            </article>

            <article class="topic-card">

                <div class="topic-icon">Camera</div>

                <h3>Photography</h3>

                <p>
                    Improve your skills through photography.
                </p>

            </article>

            <article class="topic-card">

                <div class="topic-icon">Building</div>

                <h3>Sales Marketing</h3>

                <p>
                    Maximize your potential with marketing strategies.
                </p>

            </article>

            <article class="topic-card">

                <div class="topic-icon">UI/UX Design</div>

                <h3>UI Design</h3>

                <p>
                    Learn creative and modern interface design.
                </p>

            </article>

            <article class="topic-card">

                <div class="topic-icon">Telephone</div>

                <h3>Communication</h3>

                <p>
                    Develop effective communication skills.
                </p>

            </article>

            <article class="topic-card">

                <div class="topic-icon">Computer</div>

                <h3>Web Development</h3>

                <p>
                    Build attractive and responsive websites.
                </p>

            </article>

            <article class="topic-card">

                <div class="topic-icon">Business</div>

                <h3>Business</h3>

                <p>
                    Understand business and management skills.
                </p>

            </article>

        </div>

    </section>


    <!-- Courses Section -->

    <section class="courses" id="courses">

        <p class="section-label">EXPLORE OUR COURSES</p>

        <h2>We Offer The Best Courses</h2>

        <!-- Search and Filter -->

        <form method="GET" action="index.php" class="course-search">

            <input
                type="text"
                name="search"
                placeholder="Search course title..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="level">

                <option value="">All Levels</option>

                <?php foreach ($levels as $level): ?>

                    <option
                        value="<?= htmlspecialchars($level['LevelID']) ?>"
                        <?= (string)$selectedLevel === (string)$level['LevelID'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($level['LevelName']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">
                Search / Filter
            </button>

            <a href="index.php">Clear</a>

        </form>

        <p>
            Total courses found: <?= $totalCourses ?>
        </p>

        <div class="course-container">

            <?php if (!$courseDetails): ?>

                <p>No records found.</p>

            <?php endif; ?>


            <?php foreach ($courseDetails as $course): ?>

                <article class="course-card">

                    <?php

                    $imageSrc = '';

                    $imageValue = $course['ImageURL'] ?? '';

                    if ($imageValue !== '') {

                        // Online image URL
                        if (filter_var($imageValue, FILTER_VALIDATE_URL)) {

                            $imageSrc = $imageValue;

                        } else {

                            // Uploaded image filename
                            $imageFilename = basename($imageValue);

                            $imageSrc = 'uploads/' . rawurlencode($imageFilename);
                        }
                    }

                    ?>

                    <?php if ($imageSrc !== ''): ?>

                        <img
                            src="<?= htmlspecialchars($imageSrc) ?>"
                            alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>"
                        >

                    <?php endif; ?>


                    <div class="course-info">

                        <span class="category">

                            <?= htmlspecialchars(
                                $course['CategoryName'] ?? 'No category'
                            ) ?>

                        </span>

                        <h3>
                            <?= htmlspecialchars($course['CourseTitle']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars(
                                $course['Description'] ?? ''
                            ) ?>
                        </p>

                        <div class="course-bottom">

                            <strong>
                                <?= htmlspecialchars(
                                    $course['Price'] ?? ''
                                ) ?>
                            </strong>

                            <span>
                                <?= htmlspecialchars(
                                    $course['DurationWeeks'] ?? ''
                                ) ?>
                                weeks
                            </span>

                        </div>

                        <p>

                            Level:

                            <?= htmlspecialchars(
                                $course['LevelName'] ?? 'Not specified'
                            ) ?>

                        </p>

                        <a href="edit.php?id=<?= (int)$course['CourseID'] ?>">
                            Edit
                        </a>

                        <a href="delete.php?id=<?= (int)$course['CourseID'] ?>">
                            Delete
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>


        <!-- Pagination -->

        <?php if ($totalCourses > 0): ?>

            <div class="pagination">

                <?php if ($page > 1): ?>

                    <a href="?<?= htmlspecialchars(
                        http_build_query(
                            array_merge(
                                $paginationParams,
                                ['page' => $page - 1]
                            )
                        )
                    ) ?>">
                        Previous
                    </a>

                <?php endif; ?>

                <span>
                    Page <?= $page ?> of <?= $totalPages ?>
                </span>

                <?php if ($page < $totalPages): ?>

                    <a href="?<?= htmlspecialchars(
                        http_build_query(
                            array_merge(
                                $paginationParams,
                                ['page' => $page + 1]
                            )
                        )
                    ) ?>">
                        Next
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </section>


    <!-- Video Section -->

    <section class="video-section" id="blog">

        <h2>Rovlix Educational Videos</h2>

        <p>
            Watch educational videos and improve your knowledge.
        </p>

        <figure>

            <video controls width="100%">

                <source
                    src="https://www.pexels.com/download/video/8829011/"
                    type="video/mp4"
                >

                Your browser does not support video.

            </video>

            <figcaption>
                Learning Together – Rovlix Education
            </figcaption>

        </figure>

    </section>


    <!-- Audio Section -->

    <section class="audio-section">

        <h2>Rovlix English Listening Practice</h2>

        <p>
            Listen, learn and improve your English with Rovlix Education.
        </p>

        <audio controls>

            <source
                src="https://www.oxfordonlineenglish.com/wp-content/uploads/2021/05/Meeting-a-classmate-full.mp3"
                type="audio/mpeg"
            >

            Your browser does not support audio.

        </audio>

    </section>


    <!-- About Section -->

    <section class="about-section">

        <h2>About Rovlix Education</h2>

        <p>
            Rovlix is an online learning platform designed to provide
            students with educational courses, study materials,
            tutorials and useful learning resources. Our mission
            is to make education accessible and enjoyable.
        </p>

    </section>

</main>


<footer>

    <h2>Rovlix Education</h2>

    <p>
        Committed To Excellence In Education.
    </p>

    <p>
        Contact: info@rolvix.com
    </p>

    <p>
        © 2026 Rovlix. All Rights Reserved.
    </p>

</footer>

</body>
</html>
