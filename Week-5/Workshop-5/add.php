<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$errors = [];

$title = '';
$description = '';
$image = '';
$alt = '';
$price = '';
$duration = '';
$categoryID = '';
$levelID = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $alt = trim($_POST['alt'] ?? '');

    // Remove dollar sign before saving to database
    $price = str_replace('$', '', trim($_POST['price'] ?? ''));

    $duration = trim($_POST['duration'] ?? '');
    $categoryID = trim($_POST['categoryID'] ?? '');
    $levelID = trim($_POST['levelID'] ?? '');

    // Validate course details
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be under 150 characters.';
    }

    if ($price === '' || !is_numeric($price) || $price < 0) {
        $errors[] = 'Enter a valid price.';
    }

    if ($duration !== '' && filter_var($duration, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Duration must be a whole number.';
    }

    if ($categoryID === '' || filter_var($categoryID, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Enter a valid Category ID.';
    }

    if ($levelID === '' || filter_var($levelID, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Enter a valid Level ID.';
    }

    // Handle image upload
    if (isset($_FILES['imageFile']) && $_FILES['imageFile']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['imageFile']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed. Please try again.';
        } elseif ($_FILES['imageFile']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Image must be smaller than 2 MB.';
        } else {

            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $fileInfo->file($_FILES['imageFile']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!array_key_exists($mimeType, $allowedTypes)) {
                $errors[] = 'Only JPG, PNG and WEBP images are allowed.';
            } else {
                $uploadDirectory = __DIR__ . '/uploads/';

                if (!is_dir($uploadDirectory)) {
                    $errors[] = 'Uploads folder does not exist.';
                } else {
                    $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
                    $destination = $uploadDirectory . $fileName;

                    if (move_uploaded_file($_FILES['imageFile']['tmp_name'], $destination)) {
                        $image = 'uploads/' . $fileName;
                    } else {
                        $errors[] = 'Could not save uploaded image.';
                    }
                }
            }
        }
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            'INSERT INTO Course
            (CourseTitle, Description, ImageURL, ImageAlt,
             Price, DurationWeeks, CategoryID, LevelID)
             VALUES
            (:title, :description, :image, :alt,
             :price, :duration, :categoryID, :levelID)'
        );

        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'image' => $image,
            'alt' => $alt,
            'price' => $price,
            'duration' => $duration === '' ? null : $duration,
            'categoryID' => $categoryID,
            'levelID' => $levelID
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - Rovlix</title>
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

        <h2>Add New Course</h2>

        <?php if ($errors): ?>

            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>

        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <label for="title">Course Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="<?= htmlspecialchars($title) ?>"
                required
            >

            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
            ><?= htmlspecialchars($description) ?></textarea>

            <label for="image">Image URL (Optional)</label>
            <input
                type="text"
                id="image"
                name="image"
                value="<?= htmlspecialchars($image) ?>"
            >

            <label for="imageFile">Upload Image (Optional)</label>
            <input
                type="file"
                id="imageFile"
                name="imageFile"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >

            <p>Maximum image size: 2 MB. Allowed formats: JPG, PNG, WEBP.</p>

            <label for="alt">Image Alt</label>
            <input
                type="text"
                id="alt"
                name="alt"
                value="<?= htmlspecialchars($alt) ?>"
            >

            <label for="price">Price</label>
            <input
                type="number"
                id="price"
                name="price"
                step="0.01"
                min="0"
                value="<?= htmlspecialchars($price) ?>"
                required
            >

            <label for="duration">Duration in Weeks</label>
            <input
                type="number"
                id="duration"
                name="duration"
                value="<?= htmlspecialchars($duration) ?>"
            >

            <label for="categoryID">Category ID</label>
            <input
                type="number"
                id="categoryID"
                name="categoryID"
                value="<?= htmlspecialchars($categoryID) ?>"
                required
            >

            <label for="levelID">Level ID</label>
            <input
                type="number"
                id="levelID"
                name="levelID"
                value="<?= htmlspecialchars($levelID) ?>"
                required
            >

            <button type="submit">Add Course</button>

            <a href="index.php">Cancel</a>

        </form>

    </section>

</main>

</body>
</html>
