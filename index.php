<?php
require_once 'functions.php';


$featuredCourses = [
    [
        "title" => "HTML Basics",
        "description" => "Learn the structure of web pages and how to use common HTML elements.",
        "image" => "https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=800",
        "alt" => "HTML code displayed on a computer screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks",
            "Type" => "Web Development"
        ]
    ],
    [
        "title" => "Introduction to CSS",
        "description" => "Learn to style web pages with colours, spacing, layouts and responsive design.",
        "image" => "https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=800",
        "alt" => "A web design workspace on a laptop",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks",
            "Type" => "Web Design"
        ]
    ],
    [
        "title" => "JavaScript Basics",
        "description" => "Make websites interactive using variables, functions and events.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800",
        "alt" => "JavaScript programming code on a monitor",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "6 weeks",
            "Type" => "Programming"
        ]
    ],
    [
        "title" => "Python Fundamentals",
        "description" => "Start programming with Python and practise problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1526379468483-7e6c5c8f6f2d?w=800",
        "alt" => "Programming code on a computer screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks",
            "Type" => "Programming"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Learning Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  
  <header>
    <h1>Learning platform</h1>
    <p>Learn Limitlessly</p>
  </header>

  <nav>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#tutorials">Tutorials</a></li>
      <li><a href="#goal">Our Goal</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>

  <hr>


  <main>

    <section id="home">
      <h2>Welcome to learning platform</h2>
      <p>A platform that help you learn every quorisity</p>

      <figure>
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRyKw2UpfNht4SzT5jn6pd2OI8lw4WyIy9tf3SkXsMDIQMdYm-6IA8ME376&s=10" alt="Students learning together" width="500">
        <figcaption>Figure 1: An investment in knowledge pays the best interest.</figcaption>
      </figure>
    </section>

    <section id="courses">
      <h2>Popular Courses</h2>
      <p>Explore our featured courses and find a topic you would like to learn.</p>

      <div class="course-grid">
        <?php foreach ($featuredCourses as $course): ?>
          <article class="course-card">
            <img src="<?= htmlspecialchars($course["image"]) ?>"
                 alt="<?= htmlspecialchars($course["alt"]) ?>">
            <div class="course-card-content">
              <span class="course-category"><?= htmlspecialchars($course["category"]["Type"]) ?></span>
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <div class="course-meta">
                <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                <span><?= htmlspecialchars($course["category"]["Length"]) ?></span>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="course-extra">
        <h2>Beginner Courses</h2>
        <p>These courses are suitable for learners who are just getting started.</p>
        <div class="course-grid beginner-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="course-card beginner-card">
              <img src="<?= htmlspecialchars($course["image"]) ?>"
                   alt="<?= htmlspecialchars($course["alt"]) ?>">
              <div class="course-card-content">
                <span class="course-category"><?= htmlspecialchars($course["category"]["Type"]) ?></span>
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <div class="course-meta">
                  <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                  <span><?= htmlspecialchars($course["category"]["Length"]) ?></span>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="course-extra course-summary">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-study-time">
          Total study time: <?= $totalWeeks ?> weeks
        </p>
      </div>
    </section>

    <section id="tutorials">
      <h2>Learn the latest tutorials</h2>

      <article>
        <h3>Learn the basics of C++</h3>
        <p>Posted on 10 April 2019</p>
        <p>C++ is a popular programming language.</p>
      </article>

      <article>
        <h3>Learn Python</h3>
        <p>Posted on 15 April 2019</p>
        <p>Python can be used on a server to create web applications.</p>
      </article>
    </section>

    <section id="media">
        <h2>Video and Audio Lessons</h2>

        <h3>Video: Sample Lesson</h3>
        <video controls poster="https://picsum.photos/id/160/800/400">
          <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
          Your browser does not support the video element.
        </video>

        <h3>Audio: Study Podcast</h3>
        <audio controls>
          <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
      </section>

  </main>

 
<aside>
    <h2>Learning Platform</h2>

    <div class="sidebar">

        <div>
            <h3>Top Tutorials</h3>
            <ul>
                <li>HTML Tutorial</li>
                <li>CSS Tutorial</li>
                <li>JavaScript Tutorial</li>
                <li>SQL Tutorial</li>
                <li>Python Tutorial</li>
                <li>PHP Tutorial</li>
            </ul>
        </div>

        <div>
            <h3>Useful Links</h3>
            <ul>
                <li><a href="#">Course</a></li>
                <li><a href="#">Resources</a></li>
                <li><a href="#">Help Center</a></li>
            </ul>
        </div>

    </div>
</aside>


  <hr>

  <section id="goal">
    <h2>Our Goal</h2>
    <p>Free and easy access to all.</p>
  </section>

  <section id="contact">
    <h2>Contact Us</h2>
    <p>Email: <a href="learning@learingplatform.org">learning@learnershub.example</a></p>
  </section>

  <hr>

  <footer>
    <p>&copy; 2026©learningplatform. All rights reserved.</p>
    <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Use</a></p>
  </footer>

</body>
</html>