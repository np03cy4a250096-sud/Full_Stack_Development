<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get username and password
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check empty fields
    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } else {

        // Check whether username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user into database
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            // Redirect to login page
            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Rovlix Online Education</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Header -->

    <header class="site-header">

        <nav>

            <a href="index.php" class="logo">
                Rovlix <span></span>
            </a>

            <a href="index.php">Home</a>

            <a href="index.php#about">About</a>

            <a href="index.php#courses">Courses</a>

        </nav>

        <a href="login.php" class="LoginButton">
            Login
        </a>

    </header>


    <!-- Registration Section -->

    <main>

        <section class="about-section">

            <h2>Create Your Account</h2>

            <p>
                Register to access Rovlix Online Education.
            </p>

            <!-- Display error message -->

            <?php if ($error): ?>

                <p>
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>


            <!-- Registration Form -->

            <form method="post" action="register.php">

                <label for="username">
                    Username
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    required
                >

                <br><br>

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

                <br><br>

                <button type="submit">
                    Register
                </button>

            </form>


            <p>
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

        </section>

    </main>

</body>

</html>
