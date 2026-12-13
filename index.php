<?php

require_once 'functions.php';
require_once 'functions.php';

// Course information
$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and the fundamentals of building websites.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600&q=80",
        "alt" => "Laptop used for web development",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Python Programming",
        "description" => "Understand programming concepts and develop problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=600&q=80",
        "alt" => "Computer screen showing programming code",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Data Fundamentals",
        "description" => "Discover databases, data analysis and information management.",
        "image" => "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80",
        "alt" => "Data charts displayed on a computer screen",
        "category" => [
            "Name" => "Data",
            "Level" => "Advanced",
            "Length" => "8 weeks"
        ]
    ]

];

// Task 3 and Task 4: Use reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EduSpace | Student Learning Hub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header class="header" id="home">

        <div class="container header-content">

            <a href="#home" class="logo">Edu<span>Space</span></a>

            <nav class="navigation">
                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#media">Media</a>
                <a href="#about">About</a>
            </nav>

            <a href="#courses" class="header-button">Start Learning</a>

        </div>

    </header>


    <!-- Main Layout -->
    <main class="container main-layout">

        <div class="main-content">

            <!-- Hero Section -->
            <section class="hero">

                <div class="hero-text">

                    <p class="eyebrow">YOUR LEARNING JOURNEY STARTS HERE</p>

                    <h1>
                        Learn New Skills.<br>
                        Build Your <span>Future.</span>
                    </h1>

                    <p>
                        Explore useful courses, study materials, tutorials
                        and educational resources to improve your knowledge
                        and achieve your academic goals.
                    </p>

                    <a href="#courses" class="primary-button">
                        Explore Courses →
                    </a>

                </div>

                <figure class="hero-image">

                    <img
                        src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80"
                        alt="Student learning using a laptop and study materials">

                    <figcaption>
                        Learn anytime, anywhere with EduSpace.
                    </figcaption>

                </figure>

            </section>


            <!-- Popular Courses -->
            <section class="section" id="courses">

                <div class="section-heading">

                    <div>
                        <p class="eyebrow">EXPLORE AND LEARN</p>
                        <h2>Popular Courses</h2>
                    </div>

                    <a href="#resources" class="text-link">
                        View Resources →
                    </a>

                </div>

                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= htmlspecialchars($course['image']) ?>"
                                alt="<?= htmlspecialchars($course['alt']) ?>">

                            <div class="card-content">

                                <span class="category">
                                    <?= htmlspecialchars($course['category']['Name']) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($course['title']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course['description']) ?>
                                </p>

                                <p>
                                    Level:
                                    <?= htmlspecialchars($course['category']['Level']) ?>
                                </p>

                                <p>
                                    Duration:
                                    <?= htmlspecialchars($course['category']['Length']) ?>
                                </p>

                                <a href="#resources">Explore Course →</a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- Beginner Courses -->
            <section class="section">

                <div class="section-heading">

                    <div>
                        <p class="eyebrow">START YOUR JOURNEY</p>
                        <h2>Beginner Courses</h2>
                    </div>

                </div>

                <div class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= htmlspecialchars($course['image']) ?>"
                                alt="<?= htmlspecialchars($course['alt']) ?>">

                            <div class="card-content">

                                <span class="category">
                                    <?= htmlspecialchars($course['category']['Name']) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($course['title']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course['description']) ?>
                                </p>

                                <p>
                                    Duration:
                                    <?= htmlspecialchars($course['category']['Length']) ?>
                                </p>

                                <a href="#resources">Explore Course →</a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- Course at a Glance -->
            <section class="section">

                <div class="section-heading">
                    <div>
                        <p class="eyebrow">COURSE INFORMATION</p>
                        <h2>Course at a Glance</h2>
                    </div>
                </div>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= htmlspecialchars($summary) ?></li>

                    <?php endforeach; ?>

                </ul>

                <p>
                    <strong>
                        Total study time: <?= $totalWeeks ?> weeks
                    </strong>
                </p>

            </section>


            <!-- Learning Resources -->
            <section class="section resources-section" id="resources">

                <div class="section-heading">

                    <div>
                        <p class="eyebrow">STUDY SMARTER</p>
                        <h2>Learning Resources</h2>
                    </div>

                </div>

                <div class="resource-grid">

                    <article class="resource-card">

                        <div class="resource-icon">📘</div>

                        <h3>Study Notes</h3>

                        <p>
                            Organized notes to help you understand
                            important academic topics.
                        </p>

                        <a href="https://www.w3schools.com/html/"
                           target="_blank" rel="noopener">
                            Read HTML Notes →
                        </a>

                    </article>


                    <article class="resource-card">

                        <div class="resource-icon">💻</div>

                        <h3>Online Tutorials</h3>

                        <p>
                            Learn programming and web development
                            through practical tutorials.
                        </p>

                        <a href="https://www.w3schools.com/css/"
                           target="_blank" rel="noopener">
                            Learn CSS →
                        </a>

                    </article>


                    <article class="resource-card">

                        <div class="resource-icon">📚</div>

                        <h3>Reference Materials</h3>

                        <p>
                            Find useful documentation and references
                            for your academic studies.
                        </p>

                        <a href="https://developer.mozilla.org/en-US/docs/Web"
                           target="_blank" rel="noopener">
                            Explore MDN →
                        </a>

                    </article>


                    <article class="resource-card">

                        <div class="resource-icon">📝</div>

                        <h3>Practice Exercises</h3>

                        <p>
                            Improve your skills by solving
                            programming exercises.
                        </p>

                        <a href="https://www.w3schools.com/exercises/"
                           target="_blank" rel="noopener">
                            Start Practicing →
                        </a>

                    </article>

                </div>

            </section>


            <!-- Multimedia Section -->
            <section class="section media-section" id="media">

                <div class="section-heading">

                    <div>
                        <p class="eyebrow">LEARN THROUGH MEDIA</p>
                        <h2>Video and Audio Learning</h2>
                    </div>

                </div>

                <div class="media-grid">

                    <article class="media-card">

                        <h3>Video Tutorial</h3>

                        <p>
                            Watch an educational video to improve
                            your understanding of web development.
                        </p>

                        <video controls preload="metadata">

                            <source
                                src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                                type="video/mp4">

                            Your browser does not support video.

                        </video>

                        <p class="media-caption">
                            Educational video example.
                        </p>

                    </article>


                    <article class="media-card">

                        <h3>Audio Learning</h3>

                        <p>
                            Listen to educational audio while
                            reviewing your study materials.
                        </p>

                        <audio controls preload="metadata">

                            <source
                                src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                                type="audio/mpeg">

                            Your browser does not support audio.

                        </audio>

                        <p class="media-caption">
                            Audio player demonstration.
                        </p>

                    </article>

                </div>

            </section>


            <!-- Study Tips -->
            <section class="section tips-section">

                <div class="section-heading">

                    <div>
                        <p class="eyebrow">STUDY EFFECTIVELY</p>
                        <h2>Helpful Study Tips</h2>
                    </div>

                </div>

                <div class="tips-list">

                    <article class="tip">

                        <span>01</span>

                        <div>
                            <h3>Create a Study Schedule</h3>

                            <p>
                                Plan your daily study activities
                                and manage your time effectively.
                            </p>
                        </div>

                    </article>


                    <article class="tip">

                        <span>02</span>

                        <div>
                            <h3>Practice Regularly</h3>

                            <p>
                                Review your lessons and practice
                                what you learn every day.
                            </p>
                        </div>

                    </article>


                    <article class="tip">

                        <span>03</span>

                        <div>
                            <h3>Take Short Breaks</h3>

                            <p>
                                Take breaks between study sessions
                                to maintain your concentration.
                            </p>
                        </div>

                    </article>

                </div>

            </section>

        </div>


        <!-- Sidebar -->
        <aside class="sidebar">

            <section class="sidebar-card welcome-card">

                <p class="eyebrow">WELCOME STUDENTS</p>

                <h2>Your Learning Space</h2>

                <p>
                    A place to discover knowledge, develop skills
                    and explore new opportunities.
                </p>

                <a href="#about" class="text-link">Learn More →</a>

            </section>


            <section class="sidebar-card">

                <h2>Latest Announcements</h2>

                <article class="announcement">

                    <span class="announcement-date">01 NOV 2026</span>

                    <h3>New Learning Resources</h3>

                    <p>
                        Explore our latest collection of
                        programming and web development materials.
                    </p>

                </article>


                <article class="announcement">

                    <span class="announcement-date">05 NOV 2026</span>

                    <h3>Study Tips Updated</h3>

                    <p>
                        New tips are available to help students
                        organize their study routines.
                    </p>

                </article>

            </section>


            <section class="sidebar-card">

                <h2>Quick Links</h2>

                <ul class="quick-links">

                    <li><a href="#courses">Browse Courses</a></li>

                    <li><a href="#resources">Study Materials</a></li>

                    <li><a href="#media">Video Tutorials</a></li>

                    <li>
                        <a href="https://www.w3schools.com/"
                           target="_blank" rel="noopener">
                            W3Schools
                        </a>
                    </li>

                    <li>
                        <a href="https://developer.mozilla.org/"
                           target="_blank" rel="noopener">
                            MDN Web Docs
                        </a>
                    </li>

                </ul>

            </section>


            <section class="sidebar-card quote-card">

                <h2>Learning Quote</h2>

                <blockquote>
                    "The beautiful thing about learning is that
                    nobody can take it away from you."
                </blockquote>

                <p>— B. B. King</p>

            </section>

        </aside>

    </main>


    <!-- About Section -->
    <section class="about-section" id="about">

        <div class="container about-content">

            <div>
                <p class="eyebrow">ABOUT EDUSPACE</p>
                <h2>Knowledge for Every Student</h2>
            </div>

            <p>
                EduSpace is a student learning resource platform
                designed to provide easy access to educational
                materials, tutorials and academic information.
                Our goal is to support students in their
                learning journey through useful and accessible
                online resources.
            </p>

        </div>

    </section>


    <!-- Footer -->
    <footer class="footer">

        <div class="container footer-content">

            <div>

                <a href="#home" class="logo footer-logo">
                    Edu<span>Space</span>
                </a>

                <p>Learn. Explore. Grow.</p>

            </div>


            <div class="footer-links">

                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#about">About</a>

            </div>


            <p class="copyright">
                © 2026 EduSpace. All rights reserved.
            </p>

        </div>

    </footer>

</body>
</html>
