<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$levels      = courseLevels();
$errors      = [];
$title       = '';
$description = '';
$level       = '';
$length      = '';
$type        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level       = trim($_POST['level'] ?? '');
    $length      = trim($_POST['length'] ?? '');
    $type        = trim($_POST['type'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }
    if (!in_array($level, $levels, true)) {
        $errors[] = 'Please choose a valid level.';
    }
    $lengthInt = filter_var($length, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 52],
    ]);
    if ($lengthInt === false) {
        $errors[] = 'Length must be a whole number of weeks (1 to 52).';
    }
    if ($type === '' || mb_strlen($type) > 50) {
        $errors[] = 'Type is required and must fit the type column.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Courses
                    (CourseTitle, CourseDescription, CourseImage, Level, Length, Type)
                 VALUES (:title, :description, :image, :level, :length, :type)'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description === '' ? null : $description,
                'image'       => $imageFile, // NULL when no file was chosen
                'level'       => $level,
                'length'      => $lengthInt,
                'type'        => $type,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Add Course';
require __DIR__ . '/header.php';
?>

  <main class="single">
    <section>
      <h2>Add Course</h2>

      <?php if ($errors): ?>
        <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <label for="title">Title</label>
        <input type="text" id="title" name="title"
               value="<?= htmlspecialchars($title) ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>

        <label for="level">Level</label>
        <select id="level" name="level">
          <option value="">Choose a level</option>
          <?php foreach ($levels as $lvl): ?>
            <option value="<?= htmlspecialchars($lvl) ?>"
              <?= $level === $lvl ? 'selected' : '' ?>>
              <?= htmlspecialchars($lvl) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label for="length">Length (weeks)</label>
        <input type="text" id="length" name="length"
               value="<?= htmlspecialchars($length) ?>">

        <label for="type">Type</label>
        <input type="text" id="type" name="type"
               value="<?= htmlspecialchars($type) ?>">

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Add</button>
      </form>
    </section>
  </main>

<?php require __DIR__ . '/footer.php'; ?>
