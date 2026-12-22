<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle, CourseImage FROM Courses WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['CourseImage'])) {
            $path = __DIR__ . '/uploads/'
                . basename($record['CourseImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

$pageTitle = 'Delete Course';
require __DIR__ . '/header.php';
?>

  <main class="single">
    <section>
      <h2>Delete Course</h2>

      <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <p>Are you sure you want to delete
         <strong><?= htmlspecialchars($record['CourseTitle']) ?></strong>?</p>

      <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </section>
  </main>

<?php require __DIR__ . '/footer.php'; ?>
