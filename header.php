<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Student Learning Platform') ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>Learning platform</h1>
    <p>Learn Limitlessly</p>
  </header>

  <nav>
    <ul>
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="index.php#tutorials">Tutorials</a></li>
      <li><a href="index.php#goal">Our Goal</a></li>
      <li><a href="index.php#contact">Contact</a></li>
      <li><a href="add.php">Add Course</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="logout.php">Logout</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <hr>
