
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
    </nav>

    <a href="#login" class="LoginButton">Login/Register</a>
</header>


<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/functions.php';
$courses = [
    [
        "title" => "The Complete Guide to Learning",
        "description" => "Learn important skills with expert guidance.",
        "image" => "https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600",
        "alt" => "Students learning together",
        "price" => "$45.00",
        "category" => [
            "Name" => "Education",
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Creative Teaching Skills",
        "description" => "Improve your teaching and learning methods.",
        "image" => "https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600",
        "alt" => "Teacher teaching students",
        "price" => "$40.00",
        "category" => [
            "Name" => "Teaching",
            "Level" => "Intermediate",
            "Length" => 4
        ]
    ],
    [
        "title" => "Student Success Program",
        "description" => "Develop knowledge and achieve your goals.",
        "image" => "https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=600",
        "alt" => "University students studying",
        "price" => "$50.00",
        "category" => [
            "Name" => "Student Life",
            "Level" => "Beginner",
            "Length" => 5
        ]
    ],
    [
        "title" => "Effective Study Techniques",
        "description" => "Discover better ways to study and revise.",
        "image" => "https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=600",
        "alt" => "Student writing study notes",
        "price" => "$35.00",
        "category" => [
            "Name" => "Study Skills",
            "Level" => "Advanced",
            "Length" => 3
        ]
    ],
    [
        "title" => "Digital Learning Skills",
        "description" => "Explore useful digital learning tools.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Students using laptops",
        "price" => "$42.00",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Personal Development",
        "description" => "Build confidence and improve yourself.",
        "image" => "https://images.unsplash.com/photo-1517842645767-c639042777db?w=600",
        "alt" => "Notebook and stationery",
        "price" => "$30.00",
        "category" => [
            "Name" => "Personal Growth",
            "Level" => "Intermediate",
            "Length" => 2
        ]
    ]
];

// Get beginner courses using array_filter
$beginnerCourses = getCoursesByLevel($courses, "Beginner");

// Generate course summaries using array_map
$courseSummaries = getCourseSummaries($courses);

// Calculate total duration using array_reduce
$totalWeeks = getTotalWeeks($courses);
?>

<main>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <p class="small-title">Better Learning Future With Us</p>

            <h1>
                Committed To<br>
                Learn Excellence<br>
                In Education
            </h1>

            <p class="description">
                Discover the possibilities of online education and unlock your true potential.
                Expand your mind with online education.
            </p>

            <a href="#courses" class="primary-btn">Get Started From Today.</a>
        </div>

        <figure class="hero-image">
            <img src="https://media.istockphoto.com/id/2030273730/photo/happy-post-graduate-student-smiling-at-the-library.jpg?s=612x612&w=0&k=20&c=PSCLJZxJJb6XuWzMUeTMRRtX3liLl-TjZmg_ncQVN4g="
                 alt="Smiling Student Holding Books">

            <figcaption>Learn today, succed tomorrow!.</figcaption>
        </figure>
    </section>

    <section class="topic" id="about">
        <p class="section-label">Course Categories</p>
        <h2>Popular Topics To Learn</h2>

        <div class="topic-container">

            <article class="topic-card">
                <div class="topic-icon">Tree</div>
                <h3>Lifestyle</h3>
                <p>Enhance yourself for a more peaceful lifestyle.</p>
            </article>

            <article class="topic-card">
                <div class="topic-icon">Motivation</div>
                <h3>Motivation</h3>
                <p>Keep moving forward to reach your ultimate goals.</p>
            </article>

            <article class="topic-card">
                <div class="topic-icon">Camera</div>
                <h3>Photography</h3>
                <p>Improve your skills through photography.</p>
            </article>

            <article class="topic-card">
                <div class="topic-icon">Building</div>
                <h3>Sales Marketing</h3>
                <p>Maximize your potential with marketing strategies.</p>
            </article>

            <article class="topic-card">
                <div class="topic-icon">UI/UX Design</div>
                <h3>UI Design</h3>
                <p>Learn creative and modern interface design.</p>
            </article>

            <article class="topic-card">
                <div class="topic-icon">Telephone</div>
                <h3>Communication</h3>
                <p>Develop effective communication skills.</p>
            </article>

            <article class="topic-card">
                <div class="topic-icon">Computer</div>
                <h3>Web Development</h3>
                <p>Build attractive and responsive websites.</p>
            </article>

            <article class="topic-card">
                <div class="topic-icon">Business</div>
                <h3>Business</h3>
                <p>Understand business and management skills.</p>
            </article>

        </div>
    </section>

    <section class="courses" id="courses">
        <p class="section-label">EXPLORE OUR COURSES</p>
        <h2>We Offer The Best Courses</h2>

        <div class="course-container">

            <?php foreach ($courses as $course): ?>

                <article class="course-card">

                    <img src="<?php echo htmlspecialchars($course['image']); ?>"
                         alt="<?php echo htmlspecialchars($course['alt']); ?>">

                    <div class="course-info">

                        <span class="category">
                            <?php echo htmlspecialchars($course['category']['Name']); ?>
                        </span>

                        <h3>
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($course['description']); ?>
                        </p>

                        <div class="course-bottom">
                            <strong>
                                <?php echo htmlspecialchars($course['price']); ?>
                            </strong>
                            <span></span>
                        </div>

                    </div>
                </article>

            <?php endforeach; ?>

        </div>
    </section>

    <section class="beginner-courses">
        <p class="section-label">START LEARNING</p>
        <h2>Beginner Courses</h2>

        <div class="course-container">

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="course-card">

                    <img src="<?php echo htmlspecialchars($course['image']); ?>"
                         alt="<?php echo htmlspecialchars($course['alt']); ?>">

                    <div class="course-info">

                        <span class="category">
                            <?php echo htmlspecialchars($course['category']['Name']); ?>
                        </span>

                        <h3>
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($course['description']); ?>
                        </p>

                        <div class="course-bottom">
                            <strong>
                                <?php echo formatDuration($course['category']['Length']); ?>
                            </strong>
                        </div>

                    </div>
                </article>

            <?php endforeach; ?>

        </div>
    </section>

    <section class="course-summary">

        <h2>Course at a Glance</h2>

        <ul>
            <?php foreach ($courseSummaries as $summary): ?>
                <li><?php echo htmlspecialchars($summary); ?></li>
            <?php endforeach; ?>
        </ul>

        <h3>Total Study Time</h3>

        <p><?php echo formatDuration($totalWeeks); ?></p>

    </section>

    <section class="video-section" id="blog">
        <h2>Rovlix Educational Videos</h2>
        <p>Watch educational videos and improve your knowledge.</p>

        <figure>
            <video controls width="100%">
                <source src="https://www.pexels.com/download/video/8829011/" type="video/mp4">
                Your browser does not support video.
            </video>

            <figcaption>Learning Together – Rovlix Education</figcaption>
        </figure>
    </section>

    <section class="audio-section">
        <h2>Rovlix English Listening Practice</h2>
        <p>Listen, learn and improve your English with Rovlix Education.</p>

        <audio controls>
            <source src="https://www.oxfordonlineenglish.com/wp-content/uploads/2021/05/Meeting-a-classmate-full.mp3"
                    type="audio/mpeg">
            Your browser does not support audio.
        </audio>
    </section>

    <section class="about-section" id="pricing">
        <h2>About Rolvix Education</h2>

        <p>
            Rolvix is an online learning platform designed to provide students
            with educational courses, study materials, tutorials and useful
            learning resources. Our mission is to make education accessible
            and enjoyable.
        </p>
    </section>

</main>

<footer id="shop">
    <h2>Rolvix Education</h2>
    <p>Committed To Excellence In Education.</p>
    <p>Contact: info@rolvix.com</p>
    <p>© 2026 Rolvix. All Rights Reserved.</p>
</footer>

</body>
</html>
