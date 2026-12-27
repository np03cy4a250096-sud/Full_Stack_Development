
<header class="site-header">

    <nav>

        <a href="index.php" class="logo">
            Rovlix <span></span>
        </a>

        <a href="index.php#home">Home</a>

        <a href="index.php#about">About</a>

        <a href="index.php#courses">Courses</a>

        <a href="add.php">Add Course</a>

    </nav>

    @if (isset($username) && $username !== '')

        <span>
            Welcome, {{ $username }}
        </span>

        <a href="logout.php" class="LoginButton">
            Logout
        </a>

    @else

        <a href="login.php" class="LoginButton">
            Login
        </a>

        <a href="register.php" class="LoginButton">
            Register
        </a>

    @endif

</header>
