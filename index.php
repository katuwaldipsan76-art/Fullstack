<?php
require_once 'function.php';
$resources = [
    [
        "title"       => "HTML and CSS",
        "description" => "Learn web development.",
        "image"       => "images/html.png",
        "alt"         => "HTML and CSS code on a screen",
        "link"        => "https://www.w3schools.com",
        "category"    => [
            "Level"  => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title"       => "Programming",
        "description" => "Learn programming basics.",
        "image"       => "images/programming.png",
        "alt"         => "Programming logic and code editor",
        "link"        => "https://www.w3schools.com",
        "category"    => [
            "Level"  => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title"       => "Study Skills",
        "description" => "Improve your study skills.",
        "image"       => "images/study.png",
        "alt"         => "Student desk with study notes",
        "link"        => "https://www.khanacademy.org",
        "category"    => [
            "Level"  => "Intermediate",
            "Length" => "3 weeks"
        ]
    ]
];

$beginnerResources = getCoursesByLevel($resources, "Beginner");
$courseSummaries   = getCourseSummaries($resources);
$totalWeeks        = getTotalWeeks($resources);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>LearnHub</h1>
  <p>A simple student learning resource website</p>
</header>
<nav>
  <a href="#home">Home</a>
  <a href="#resources">Resources</a>
  <a href="#beginner">Beginner</a>
  <a href="#glance">At a Glance</a>
  <a href="#media">Media</a>
</nav>
<main id="home">
  <section class="welcome">
    <h2>Welcome to LearnHub</h2>
    <p>Find useful study resources, tutorials and learning materials in one place.</p>
  </section>

  <div class="layout">
    <!-- Task 2: All Learning Resources -->
    <section class="main-content" id="resources">
      <h2>Learning Resources</h2>
      <div class="cards">
        <?php foreach ($resources as $resource): ?>
          <article class="card">
            <img src="<?= $resource["image"] ?>" alt="<?= $resource["alt"] ?>">
            <h3><?= $resource["title"] ?></h3>
            <p><?= $resource["description"] ?></p>
            <p class="category-tag"><?= $resource["category"]["Level"] ?> · <?= $resource["category"]["Length"] ?></p>
            <a class="btn-link" href="<?= $resource["link"] ?>" target="_blank" rel="noopener">Learn More</a>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Task 3.2 & 3.3: Course at a Glance + Total Study Time -->
    <aside id="glance">
      <h2>Course at a Glance</h2>
      <ul>
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="total-time"><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
    </aside>
  </div>

  <!--  (array_filter) -->
  <section class="main-content" id="beginner">
    <h2>Beginner Courses</h2>
    <div class="cards">
      <?php foreach ($beginnerResources as $resource): ?>
        <article class="card">
          <img src="<?= $resource["image"] ?>" alt="<?= $resource["alt"] ?>">
          <h3><?= $resource["title"] ?></h3>
          <p><?= $resource["description"] ?></p>
          <p class="category-tag"><?= $resource["category"]["Level"] ?> · <?= $resource["category"]["Length"] ?></p>
          <a class="btn-link" href="<?= $resource["link"] ?>" target="_blank" rel="noopener">Learn More</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="media">
    <h2>Learning Media</h2>
    <h3>Video</h3>
    <video controls width="400">
      <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
      Your browser does not support video.
    </video>
    <h3>Audio</h3>
    <audio controls>
      <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
      Your browser does not support audio.
    </audio>
  </section>
</main>
<footer>
  <p>LearnHub | Student Learning Resource Platform</p>
</footer>
</body>
</html>