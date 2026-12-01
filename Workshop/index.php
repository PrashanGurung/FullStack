<?php
  require_once 'functions.php';

  // Task 2: all repeated topic cards live in one array.
  // Each item is its own array; "category" holds the Level and Length.
  $featuredCourses = [
    [
      "number"      => "01",
      "title"       => "Cutting & Trimming",
      "description" => "The most important skill in editing. Learn how to import footage, remove mistakes and arrange clips on the timeline.",
      "image"       => "Assets/1.png",
      "alt"         => "Kdenlive video editor showing clips arranged on a timeline",
      "category"    => ["Level" => "Beginner", "Length" => 2]
    ],
    [
      "number"      => "02",
      "title"       => "Transitions",
      "description" => "Move smoothly between clips using fades, dissolves and simple cuts.",
      "image"       => "Assets/2.jpg",
      "alt"         => "Fade transition between two clips on an editing timeline",
      "category"    => ["Level" => "Beginner", "Length" => 1]
    ],
    [
      "number"      => "03",
      "title"       => "Audio & Music",
      "description" => "Add background music, adjust volume levels and clean up voice recordings.",
      "image"       => "Assets/3.webp",
      "alt"         => "Audio volume keyframes on a clip in a video editor",
      "category"    => ["Level" => "Intermediate", "Length" => 3]
    ],
    [
      "number"      => "04",
      "title"       => "Colour Correction",
      "description" => "Fix brightness and contrast so your footage looks clean and consistent.",
      "image"       => "Assets/4.png",
      "alt"         => "Effects panel with colour and brightness controls in a video editor",
      "category"    => ["Level" => "Intermediate", "Length" => 2]
    ],
    [
      "number"      => "05",
      "title"       => "Exporting",
      "description" => "Choose the right format and resolution to share your video online.",
      "image"       => "Assets/5.webp",
      "alt"         => "Dialog window for exporting a finished video to disc",
      "category"    => ["Level" => "Beginner", "Length" => 1]
    ]
  ];

  // Task 3 + 4: array_filter / array_map / array_reduce, wrapped in functions
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Video Editing For Dummies</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <nav>
      <a href="#" class="logo">Video Editing <span>For Dummies</span></a>
      <ul class="nav-links">
        <li><a href="#about">About</a></li>
        <li><a href="#topics">Topics</a></li>
        <li><a href="#beginner">Beginner</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">

      <section class="hero">
        <figure>
          <video controls poster="Assets/Image.jpg">
            <source src="Assets/Video.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <figcaption>Intro: what you will learn</figcaption>
        </figure>
        <div class="hero-text">
          <p class="eyebrow">Beginner Guide</p>
          <h1>Video Editing For Dummies</h1>
          <p>Learn how to turn raw footage into a finished video, one simple step at a time.</p>
          <a href="#topics" class="button">Start Learning</a>
        </div>
      </section>

      <section class="gallery-section" id="topics">
        <h2>Topics</h2>

        <div class="gallery">
          <?php foreach ($featuredCourses as $index => $course): ?>
            <article class="card<?= $index === 0 ? ' feature' : '' ?>">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <p class="card-meta"><span><?= $course["number"] ?></span><?= htmlspecialchars($course["title"]) ?></p>
                <p><?= $course["description"] ?></p>
                <p class="card-info"><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="gallery-section" id="beginner">
        <h2>Beginner Courses</h2>

        <div class="gallery">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <p class="card-meta"><span><?= $course["number"] ?></span><?= htmlspecialchars($course["title"]) ?></p>
                <p><?= $course["description"] ?></p>
                <p class="card-info"><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

    </div>

    <aside id="about">
      <h2>Getting Started</h2>

      <figure>
        <img src="Assets/Figure.png" alt="Full editing window of a free video editor with preview, project bin and timeline">
        <figcaption>A video editing window. Image: Kdenlive team, Wikimedia Commons (CC BY 3.0)</figcaption>
      </figure>
      <audio controls>
        <source src="Assets/Audio.mp3" type="audio/mpeg">
        Your browser does not support the audio tag.
      </audio>

      <p>Listen to a short audio guide with tips for your first edit.</p>

      <h3>Course at a Glance</h3>
      <ul class="glance-list">
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>

      <h3>Free Software</h3>
      <ul class="tag-list">
        <li>DaVinci Resolve</li>
        <li>CapCut</li>
        <li>Shotcut</li>
        <li>Kdenlive</li>
      </ul>

      <h3>Practice Projects</h3>
      <dl class="meta-list">
        <dt>Project 1</dt>
        <dd>Edit a 30-second clip from your phone and add background music.</dd>
        <dt>Project 2</dt>
        <dd>Make a short slideshow video with text and transitions.</dd>
      </dl>
    </aside>

  </main>

  <footer id="contact">
    <p>Prashan Gurung</p>
    <p>Herald College Kathmandu</p>
    <p class="footer-mail"><a href="mailto:Prashan@example.com">Prashan@example.com</a></p>
    <small>Built for 5CS045 Full Stack Web Development, Week 2.</small>
  </footer>

</body>
</html>
