@extends('layout')

@section('title', 'Rovlix Online Education')

@section('content')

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
                value="{{ $search }}"
            >

            <select name="level">

                <option value="">All Levels</option>

                @foreach ($levels as $level)

                    <option
                        value="{{ $level['LevelID'] }}"
                        {{ (string)$selectedLevel === (string)$level['LevelID'] ? 'selected' : '' }}
                    >
                        {{ $level['LevelName'] }}
                    </option>

                @endforeach

            </select>

            <button type="submit">
                Search / Filter
            </button>

            <a href="index.php">Clear</a>

        </form>

        <p>
            Total courses found: {{ $totalCourses }}
        </p>

        <div class="course-container">

            @forelse ($courseDetails as $course)

                @include('partials.resource-card', [
                    'resource' => $course
                ])

            @empty

                <p>
                    No resources match your search.
                </p>

            @endforelse

        </div>


        <!-- Pagination -->

        @if ($totalCourses > 0)

            <div class="pagination">

                @if ($page > 1)

                    <a href="?{{ http_build_query(array_merge($paginationParams, ['page' => $page - 1])) }}">
                        Previous
                    </a>

                @endif

                <span>
                    Page {{ $page }} of {{ $totalPages }}
                </span>

                @if ($page < $totalPages)

                    <a href="?{{ http_build_query(array_merge($paginationParams, ['page' => $page + 1])) }}">
                        Next
                    </a>

                @endif

            </div>

        @endif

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

@endsection
