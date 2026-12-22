<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$levels  = $pdo->query('SELECT LevelID, LevelName FROM level ORDER BY LevelID')->fetchAll();
$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.Title, m.Description, m.ImageURL, m.ImageAlt,
               m.LengthWeeks, l.LevelName'
     . $fromSql . ' LEFT JOIN level l ON l.LevelID = m.LevelID' . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$pageTitle = 'Student Learning Platform';
require __DIR__ . '/header.php';
?>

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

      <form method="get" action="index.php" class="search-form">
        <input type="search" name="q" placeholder="Search"
               value="<?= htmlspecialchars($search) ?>">

        <select name="filter">
          <option value="">All levels</option>
          <?php foreach ($levels as $lvl): ?>
            <option value="<?= (int) $lvl['LevelID'] ?>"
              <?= $filter === (string) $lvl['LevelID'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($lvl['LevelName']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <button type="submit">Search</button>
        <a href="index.php">Reset</a>
      </form>

      <div class="course-grid">
        <?php if (!$rows): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <?php foreach ($rows as $row): ?>
          <article class="course-card">
            <?php if (!empty($row['ImageURL'])): ?>
              <img src="<?= htmlspecialchars($row['ImageURL']) ?>" alt="<?= htmlspecialchars($row['ImageAlt'] ?? '') ?>">
            <?php endif; ?>
            <div class="course-card-content">
              <h3><?= htmlspecialchars($row['Title']) ?></h3>
              <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>
              <div class="course-meta">
                <span><?= htmlspecialchars($row['LevelName'] ?? '') ?></span>
                <span><?= htmlspecialchars(formatDuration((int) $row['LengthWeeks'])) ?></span>
              </div>
              <div class="course-actions">
                <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="pagination">
        <?php
        for ($i = 1; $i <= $totalPages; $i++) {
            $linkParams = ['page' => $i];
            if ($search !== '') {
                $linkParams['q'] = $search;
            }
            if ($filter !== '') {
                $linkParams['filter'] = $filter;
            }
            $url = 'index.php?' . http_build_query($linkParams);
            $class = $i === $page ? ' class="current"' : '';
            echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
        }
        ?>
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

<?php require __DIR__ . '/footer.php'; ?>
