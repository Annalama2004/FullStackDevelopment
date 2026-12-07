<?php
require_once 'functions.php';

$featuredTopics = [

    [
        "title" => "Object-Oriented Programming",
        "description" => "OOP organises code into objects made from classes, like a blueprint. It makes programs easier to reuse and update.",
        "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600",
        "alt" => "Code on a computer screen",
        "video" => "https://www.w3schools.com/html/mov_bbb.mp4",
        "audio" => "https://www.w3schools.com/html/horse.mp3",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Artificial Intelligence",
        "description" => "AI lets computers learn from data and make decisions. It powers voice assistants, chatbots and smart suggestions.",
        "image" => "https://images.unsplash.com/photo-1677442136019-21780ecad995?w=600",
        "alt" => "Artificial intelligence illustration",
        "video" => "https://www.w3schools.com/html/movie.mp4",
        "audio" => "https://www.w3schools.com/html/horse.mp3",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Technology Today",
        "description" => "Technology combines hardware and software to run our daily lives. Learn about the cloud, cyber security and smart devices.",
        "image" => "https://images.unsplash.com/photo-1518770660439-4636190af475?w=600",
        "alt" => "Close-up of a computer circuit board",
        "video" => "https://www.w3schools.com/html/mov_bbb.mp4",
        "audio" => "https://www.w3schools.com/html/horse.mp3",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Web Development",
        "description" => "Build websites with HTML for structure, CSS for style and JavaScript for interaction.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Laptop with web code on a desk",
        "video" => "https://www.w3schools.com/html/movie.mp4",
        "audio" => "https://www.w3schools.com/html/horse.mp3",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ]

];

$resources = [
    ["name" => "W3Schools", "link" => "https://www.w3schools.com/", "text" => "HTML, CSS and JavaScript."],
    ["name" => "MDN Web Docs", "link" => "https://developer.mozilla.org/", "text" => "Web development guides."],
    ["name" => "Elements of AI", "link" => "https://www.elementsofai.com/", "text" => "Free AI course."]
];

$facts = [
    "The first website went online in 1991.",
    "The term \"Artificial Intelligence\" was first used in 1956.",
    "An early computer \"bug\" was a real moth found in a computer in 1947."
];

$beginnerTopics = getCoursesByLevel($featuredTopics, "Beginner");

$topicSummaries = getCourseSummaries($featuredTopics);

$totalWeeks = getTotalWeeks($featuredTopics);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anna - StudySpace</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <div class="header-content">
            <h2>Anna - StudySpace</h2>
            <nav>
                <?php
                $navItems = ["Home", "Topics", "Progress", "Resources"];

                foreach ($navItems as $navItem):
                ?>
                    <a href="#<?= strtolower($navItem) ?>"><?= $navItem ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <main>

        <section class="welcome" id="home">
            <div>
                <p class="welcome-label">YOUR COMPUTING STUDY SPACE</p>
                <h1>Learn Computing, One Step at a Time</h1>
                <p>Explore programming, AI and web development in one place.</p>
                <a href="#topics" class="button">Start Learning</a>
            </div>
            <figure>
                <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600" alt="Laptop showing code on a desk">
                <figcaption>Learn something new every day.</figcaption>
            </figure>
        </section>

        <section class="topics" id="topics">
            <h2>Explore Topics</h2>
            <p>Pick a topic, read the overview, then watch or listen to learn more.</p>

            <div class="topic-list">

                <?php foreach ($featuredTopics as $topic): ?>

                    <article class="topic-card">
                        <img src="<?= $topic["image"] ?>" alt="<?= $topic["alt"] ?>">
                        <h3><?= $topic["title"] ?></h3>
                        <p><?= $topic["description"] ?></p>
                        <a class="resource-link" href="<?= $topic["video"] ?>" target="_blank">Watch Video</a>
                        <a class="resource-link" href="<?= $topic["audio"] ?>" target="_blank">Listen to Audio</a>
                        <p class="topic-info">
                            <?= $topic["category"]["Level"] ?>
                            -
                            <?= formatDuration((int)$topic["category"]["Length"]) ?>
                        </p>
                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <section class="topics">
            <h2>Beginner Topics</h2>
            <p>Start with these beginner-friendly topics.</p>

            <div class="topic-list">

                <?php foreach ($beginnerTopics as $topic): ?>

                    <article class="topic-card">
                        <img src="<?= $topic["image"] ?>" alt="<?= $topic["alt"] ?>">
                        <h3><?= $topic["title"] ?></h3>
                        <p><?= $topic["description"] ?></p>
                        <p class="topic-info">
                            <?= $topic["category"]["Level"] ?>
                            -
                            <?= formatDuration((int)$topic["category"]["Length"]) ?>
                        </p>
                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <section class="dashboard">

            <div class="box">
                <h2>Topics at a Glance</h2>
                <ul>
                    <?php foreach ($topicSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="box">
                <h2>Total Study Time</h2>
                <p class="progress-number"><?= $totalWeeks ?> weeks</p>
                <p>Complete all topics and improve your skills.</p>
            </div>

        </section>

        <section class="dashboard" id="progress">

            <div class="box">
                <h2>Your Study Progress</h2>
                <p class="progress-number">65%</p>
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
                <p class="progress-message">You're making good progress!</p>
            </div>

            <div class="box">
                <h2>Daily Reminder</h2>
                <p>Practise makes progress. Spend 30 minutes coding today.</p>
            </div>

        </section>

        <section class="extra-content" id="resources">

            <div class="box">
                <h2>Learning Resources</h2>
                <ul>
                    <?php foreach ($resources as $resource): ?>
                        <li><a href="<?= $resource["link"] ?>" target="_blank"><?= $resource["name"] ?></a> - <?= $resource["text"] ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="box">
                <h2>Did You Know?</h2>
                <ul>
                    <?php foreach ($facts as $fact): ?>
                        <li><?= $fact ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

        </section>

    </main>

    <footer>
        <p>Learn, practise and achieve your goals.</p>
        <p class="copyright">&copy; <?= date("Y") ?> StudySpace. All rights reserved.</p>
    </footer>

</body>
</html>