<?php
require_once 'functions.php';
require_once 'functions.php'; // Including it again is safe because require_once loads it only once.

// Course data: each course has the same fields.
$featuredCourses = [
    [
        "title" => "Introduction to HTML",
        "description" => "Learn the basics of HTML and create your first webpage.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=700",
        "alt" => "Computer screen showing programming code",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://developer.mozilla.org/en-US/docs/Web/HTML"
    ],
    [
        "title" => "Basic Mathematics",
        "description" => "Understand basic mathematical concepts and formulas.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?w=700",
        "alt" => "Mathematical calculations",
        "category" => [
            "Name" => "Mathematics",
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ],
        "link" => "https://www.khanacademy.org/math"
    ],
    [
        "title" => "Science Fundamentals",
        "description" => "Explore science through interesting educational lessons.",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=700",
        "alt" => "Scientific laboratory equipment",
        "category" => [
            "Name" => "Science",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.khanacademy.org/science"
    ],
    [
        "title" => "CSS Layout and Design",
        "description" => "Learn to style webpages using CSS, Flexbox and Grid.",
        "image" => "https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=700",
        "alt" => "Laptop displaying a web design workspace",
        "category" => [
            "Name" => "Web Design",
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ],
        "link" => "https://developer.mozilla.org/en-US/docs/Web/CSS"
    ]
];

// Use the reusable functions.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eduweb | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">
        <div class="logo">
            <span class="logo-icon">E</span>
            <h2>Eduweb</h2>
        </div>

        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#categories">Categories</a>
            <a href="#resources">Resources</a>
            <a href="#beginner">Beginner Courses</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <main>

        <!-- HERO SECTION -->
        <section class="hero" id="home">
            <div class="hero-text">
                <p class="tagline">LEARN • GROW • SUCCEED</p>
                <h1>Explore Knowledge.<br>Build Your Future.</h1>
                <p>
                    Welcome to Eduweb! Discover useful study materials,
                    online tutorials and educational resources to improve
                    your knowledge and skills.
                </p>
                <a href="#resources" class="primary-btn">Explore Resources</a>
            </div>

            <figure class="hero-image">
                <img
                    src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=900"
                    alt="Students studying and working together">
                <figcaption>Learn together and achieve more.</figcaption>
            </figure>
        </section>

        <!-- LEARNING CATEGORIES -->
        <section class="section categories" id="categories">
            <div class="section-heading">
                <p class="tagline">EXPLORE SUBJECTS</p>
                <h2>Learning Categories</h2>
                <p>Choose your favourite subject and start learning.</p>
            </div>

            <div class="category-container">
                <article class="category-card">
                    <div class="category-icon">💻</div>
                    <h3>Programming</h3>
                    <p>Learn programming languages and coding skills.</p>
                </article>

                <article class="category-card">
                    <div class="category-icon">📐</div>
                    <h3>Mathematics</h3>
                    <p>Improve your mathematical and problem-solving skills.</p>
                </article>

                <article class="category-card">
                    <div class="category-icon">🔬</div>
                    <h3>Science</h3>
                    <p>Explore scientific concepts and discoveries.</p>
                </article>

                <article class="category-card">
                    <div class="category-icon">📚</div>
                    <h3>Literature</h3>
                    <p>Develop reading, writing and communication skills.</p>
                </article>
            </div>
        </section>

        <!-- MAIN CONTENT AND SIDEBAR -->
        <div class="content-layout">
            <div class="main-content">

                <!-- FEATURED RESOURCES: PHP FOREACH -->
                <section class="section" id="resources">
                    <div class="section-heading">
                        <p class="tagline">START LEARNING</p>
                        <h2>Featured Resources</h2>
                        <p>Useful resources to support your education.</p>
                    </div>

                    <div class="resource-grid">
                        <?php foreach ($featuredCourses as $course): ?>
                            <article class="resource-card">
                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>">

                                <div class="resource-info">
                                    <span class="resource-label">
                                        <?= htmlspecialchars($course["category"]["Name"]) ?>
                                    </span>

                                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                    <p><?= htmlspecialchars($course["description"]) ?></p>

                                    <p class="course-details">
                                        Level: <?= htmlspecialchars($course["category"]["Level"]) ?>
                                        <br>
                                        Length: <?= htmlspecialchars(formatDuration((int) $course["category"]["Length"])) ?>
                                    </p>

                                    <a href="<?= htmlspecialchars($course["link"]) ?>"
                                       target="_blank" rel="noopener">
                                        Read More →
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- BEGINNER COURSES: ARRAY_FILTER THROUGH FUNCTION -->
                <section class="section" id="beginner">
                    <div class="section-heading">
                        <p class="tagline">START WITH THE BASICS</p>
                        <h2>Beginner Courses</h2>
                        <p>Courses suitable for students who are just starting.</p>
                    </div>

                    <div class="resource-grid">
                        <?php foreach ($beginnerCourses as $course): ?>
                            <article class="resource-card">
                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>">

                                <div class="resource-info">
                                    <span class="resource-label">
                                        <?= htmlspecialchars($course["category"]["Name"]) ?>
                                    </span>

                                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                    <p><?= htmlspecialchars($course["description"]) ?></p>

                                    <p class="course-details">
                                        Level: <?= htmlspecialchars($course["category"]["Level"]) ?>
                                        <br>
                                        Length: <?= htmlspecialchars(formatDuration((int) $course["category"]["Length"])) ?>
                                    </p>

                                    <a href="<?= htmlspecialchars($course["link"]) ?>"
                                       target="_blank" rel="noopener">
                                        Read More →
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- COURSE SUMMARIES: ARRAY_MAP THROUGH FUNCTION -->
                <section class="section summary-section">
                    <div class="section-heading">
                        <p class="tagline">COURSE OVERVIEW</p>
                        <h2>Course at a Glance</h2>
                        <p>A quick list of all available course durations.</p>
                    </div>

                    <ul class="summary-list">
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- TOTAL: ARRAY_REDUCE THROUGH FUNCTION -->
                    <p class="total-weeks">
                        Total study time:
                        <strong><?= $totalWeeks ?> weeks</strong>
                    </p>
                </section>

                <!-- VIDEO AND AUDIO -->
                <section class="section media-section" id="media">
                    <div class="section-heading">
                        <p class="tagline">MULTIMEDIA LEARNING</p>
                        <h2>Learn Through Media</h2>
                        <p>Watch educational videos and listen to audio.</p>
                    </div>

                    <div class="media-grid">
                        <article class="media-card">
                            <h3>Educational Video</h3>
                            <video controls>
                                <source src="learning-video.mp4" type="video/mp4">
                                Your browser does not support video.
                            </video>
                            <p>Watch and learn through video lessons.</p>
                        </article>

                        <article class="media-card">
                            <h3>Educational Audio</h3>
                            <p>Listen to an audio lesson.</p>
                            <audio controls>
                                <source src="learning-audio.mp3" type="audio/mpeg">
                                Your browser does not support audio.
                            </audio>
                            <p>Improve your learning through audio.</p>
                        </article>
                    </div>
                </section>

                <!-- STUDY TIPS -->
                <section class="section study-tips">
                    <div class="section-heading">
                        <p class="tagline">STUDY SMARTER</p>
                        <h2>Smart Study Tips</h2>
                    </div>

                    <article>
                        <ul>
                            <li>Create a daily study timetable.</li>
                            <li>Take short breaks while studying.</li>
                            <li>Revise your lessons regularly.</li>
                            <li>Practice what you learn.</li>
                            <li>Avoid distractions during study time.</li>
                        </ul>
                    </article>
                </section>

            </div>

            <!-- SIDEBAR -->
            <aside class="sidebar" id="about">
                <section class="sidebar-box">
                    <h3>📢 Announcements</h3>
                    <ul>
                        <li>New learning resources are available.</li>
                        <li>Weekly study materials have been updated.</li>
                        <li>Explore new programming tutorials.</li>
                    </ul>
                </section>

                <section class="sidebar-box">
                    <h3>📅 Upcoming Activities</h3>

                    <article>
                        <h4>HTML Workshop</h4>
                        <p>Learn the basics of web development.</p>
                    </article>

                    <article>
                        <h4>Study Group</h4>
                        <p>Join other students for group learning.</p>
                    </article>
                </section>

                <section class="sidebar-box">
                    <h3>⭐ Quick Links</h3>
                    <ul>
                        <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
                        <li><a href="https://www.khanacademy.org/" target="_blank" rel="noopener">Khan Academy</a></li>
                        <li><a href="https://www.coursera.org/" target="_blank" rel="noopener">Coursera</a></li>
                    </ul>
                </section>
            </aside>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <h2>Eduweb</h2>
                <p>Your learning journey starts here.</p>
            </div>

            <div class="footer-links">
                <h3>Quick Navigation</h3>
                <a href="#home">Home</a>
                <a href="#categories">Categories</a>
                <a href="#resources">Resources</a>
            </div>

            <div class="footer-contact">
                <h3>Contact</h3>
                <p>Email: info@eduweb.com</p>
                <p>Student Learning Platform</p>
            </div>
        </div>

        <p class="copyright">
            © 2026 Eduweb. All Rights Reserved.
        </p>
    </footer>

</body>
</html>
