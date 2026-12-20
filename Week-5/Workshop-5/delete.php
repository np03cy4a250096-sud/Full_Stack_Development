<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle, ImageURL
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $del = $pdo->prepare(
            'DELETE FROM Course WHERE CourseID = :id'
        );

        $del->execute(['id' => $id]);

        // Delete uploaded image from uploads folder
        $image = $course['ImageURL'] ?? '';

        if (strpos($image, 'uploads/') === 0) {

            $filename = basename($image);

            $imagePath = __DIR__ . '/uploads/' . $filename;

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'This course could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course - Rovlix</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">
    <nav>
        <a href="index.php" class="logo">Rovlix</a>
        <a href="index.php">Home</a>
        <a href="index.php#courses">Courses</a>
    </nav>
</header>

<main>

    <section class="courses">

        <h2>Delete Course</h2>

        <?php if ($error): ?>

            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <p>
            Are you sure you want to delete
            <strong>
                <?= htmlspecialchars($course['CourseTitle']) ?>
            </strong>?
        </p>

        <form method="post">

            <button type="submit">Yes, Delete</button>

            <a href="index.php">Cancel</a>

        </form>

    </section>

</main>

</body>
</html>