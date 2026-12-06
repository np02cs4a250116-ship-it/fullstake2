
<?php
require_once 'functions.php';
require_once 'functions.php';

// Course data
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to create beautiful and responsive websites.",
        "image" => "https://placehold.co/300x150?text=Web+Development",
        "alt" => "Web Development Course",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://www.w3schools.com/html/"
    ],
    [
        "title" => "Programming",
        "description" => "Learn programming concepts and develop your coding skills.",
        "image" => "https://placehold.co/300x150?text=Programming",
        "alt" => "Programming Course",
        "category" => [
            "Name" => "Computer Science",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ],
        "link" => "https://www.w3schools.com/python/"
    ],
    [
        "title" => "Database Management",
        "description" => "Learn SQL, database design and data management.",
        "image" => "https://placehold.co/300x150?text=Database",
        "alt" => "Database Management Course",
        "category" => [
            "Name" => "Database",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.w3schools.com/sql/"
    ]
];

// Task 3 and 4: Use reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LearnHub - Student Learning Platform</title>

    <link rel="stylesheet" href="style1.css">
</head>

<body>

    <!-- HEADER -->
    <header id="home">
        <h1>LearnHub</h1>
        <p>Your Online Student Learning Platform</p>
        <p>Learn Today, Succeed Tomorrow!</p>
    </header>

    <!-- NAVIGATION -->
    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner Courses</a>
        <a href="#glance">Course Summary</a>
        <a href="#resources">Resources</a>
        <a href="#videos">Videos</a>
        <a href="#audio">Audio</a>
        <a href="#announcements">Announcements</a>
        <a href="#contact">Contact</a>
    </nav>

    <!-- MAIN CONTENT -->
    <main>

        <!-- HOME SECTION -->
        <section>
            <h2>Welcome to LearnWorld</h2>

            <p>
                Welcome to LearnHub Student Learning Resource Platform.
                This platform provides students with educational materials,
                online courses, tutorials, videos and other useful resources.
            </p>

            <figure>
                <img
                    src="https://placehold.co/600x300?text=Online+Learning"
                    alt="Students learning online">

                <figcaption>
                    Online Learning for Every Student
                </figcaption>
            </figure>
        </section>

        <!-- COURSES SECTION -->
        <section id="courses">

            <h2>Our Courses</h2>

            <?php foreach ($featuredCourses as $course): ?>

                <article>
                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>">

                    <p>
                        <?= htmlspecialchars($course["description"]) ?>
                    </p>

                    <p>
                        Category:
                        <?= htmlspecialchars($course["category"]["Name"]) ?>
                    </p>

                    <p>
                        Level:
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </p>

                    <p>
                        Duration:
                        <?= htmlspecialchars($course["category"]["Length"]) ?>
                    </p>

                    <a href="<?= htmlspecialchars($course["link"]) ?>">
                        Learn More
                    </a>
                </article>

            <?php endforeach; ?>

        </section>

        <!-- BEGINNER COURSES SECTION -->
        <section id="beginner">

            <h2>Beginner Courses</h2>

            <p>Courses suitable for beginners:</p>

            <?php foreach ($beginnerCourses as $course): ?>

                <article>
                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>">

                    <p>
                        <?= htmlspecialchars($course["description"]) ?>
                    </p>

                    <span>
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </span>
                </article>

            <?php endforeach; ?>

        </section>

        <!-- COURSE AT A GLANCE -->
        <section id="glance">

            <h2>Course at a Glance</h2>

            <ul>
                <?php foreach ($courseSummaries as $summary): ?>

                    <li><?= htmlspecialchars($summary) ?></li>

                <?php endforeach; ?>
            </ul>

            <h3>Total Study Time</h3>

            <p>
                Total study time:
                <?= $totalWeeks ?> weeks
            </p>

        </section>

        <!-- RESOURCES SECTION -->
        <section id="resources">

            <h2>Study Resources</h2>

            <p>Find useful educational resources below:</p>

            <ul>
                <li>
                    <a href="https://www.w3schools.com/">
                        W3Schools Tutorials
                    </a>
                </li>

                <li>
                    <a href="https://www.geeksforgeeks.org/">
                        GeeksforGeeks
                    </a>
                </li>

                <li>
                    <a href="https://www.khanacademy.org/">
                        Khan Academy
                    </a>
                </li>

                <li>
                    <a href="https://www.coursera.org/">
                        Coursera
                    </a>
                </li>
            </ul>

        </section>

        <!-- VIDEO SECTION -->
        <section id="videos">

            <h2>Learning Videos</h2>

            <p>
                Watch educational videos to improve your knowledge.
            </p>

            <video width="400" controls>
                <source
                    src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                    type="video/mp4">

                Your browser does not support video.
            </video>

        </section>

        <!-- AUDIO SECTION -->
        <section id="audio">

            <h2>Learning Audio</h2>

            <p>Listen to educational audio materials.</p>

            <audio controls>
                <source
                    src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                    type="audio/mpeg">

                Your browser does not support audio.
            </audio>

        </section>

        <!-- ANNOUNCEMENTS SECTION -->
        <section id="announcements">

            <h2>Latest Announcements</h2>

            <article>
                <h3>New Courses Available</h3>

                <p>
                    New programming and web development courses
                    are now available for students.
                </p>
            </article>

            <article>
                <h3>Assignment Submission</h3>

                <p>
                    Students are requested to submit their
                    assignments on time.
                </p>
            </article>

        </section>

        <!-- SIDEBAR -->
        <aside>

            <h2>Important Information</h2>

            <h3>Study Tips</h3>

            <ol>
                <li>Make a daily study schedule.</li>
                <li>Practice coding regularly.</li>
                <li>Take short breaks.</li>
                <li>Complete assignments on time.</li>
                <li>Revise your lessons daily.</li>
            </ol>

            <h3>Useful Websites</h3>

            <ul>
                <li><a href="https://www.google.com/">Google</a></li>
                <li><a href="https://www.youtube.com/">YouTube</a></li>
                <li><a href="https://www.wikipedia.org/">Wikipedia</a></li>
            </ul>

        </aside>

    </main>

    <!-- FOOTER -->
    <footer id="contact">

        <h2>Contact Us</h2>

        <p>Email: learnhub@example.com</p>

        <p>Phone: +977-9800000000</p>

        <p>
            <a href="#home">Back to Top</a>
        </p>

        <p>
            Copyright &copy; 2026 LearnHub.
            All Rights Reserved.
        </p>

    </footer>

</body>
</html>