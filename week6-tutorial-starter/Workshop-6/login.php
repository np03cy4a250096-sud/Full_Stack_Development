<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([
        trim($_POST['username'] ?? '')
    ]);

    $user = $stmt->fetch();

    // Verify password
    if (
        $user &&
        password_verify(
            $_POST['password'] ?? '',
            $user['password']
        )
    ) {

        // Create a new session ID
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;

    } else {

        $error = 'Incorrect username or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Rovlix Online Education</title>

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

        <a href="register.php" class="LoginButton">
            Register
        </a>

    </header>


    <!-- Login Section -->

    <main>

        <section class="about-section">

            <h2>Login to Your Account</h2>

            <p>
                Welcome back to Rovlix Online Education.
            </p>

            <!-- Display error message -->

            <?php if ($error): ?>

                <p>
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>


            <!-- Login Form -->

            <form method="post" action="login.php">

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
                    Login
                </button>

            </form>


            <p>
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>

        </section>

    </main>

</body>

</html>
