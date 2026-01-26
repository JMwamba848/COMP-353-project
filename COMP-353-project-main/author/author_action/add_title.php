<?php

require_once '../../database/config.php';

if (empty($_SESSION['orcid'])) {
    header('Location: ../../login/author_login.php');
    exit;
}

$orcid = $_SESSION['orcid'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title        = trim($_POST['title'] ?? '');
    $genre        = trim($_POST['genre'] ?? '');
    $pages        = trim($_POST['pages'] ?? '');
    $editor       = trim($_POST['editor'] ?? '');
    $release_date = trim($_POST['release_date'] ?? '');

    // -----------------------------
    // Basic validation
    // -----------------------------
    if ($title === '')       $errors[] = "Title is required.";
    if (!is_numeric($pages)) $errors[] = "Pages must be a number.";
    if ($release_date === '') $errors[] = "Release date is required.";

    // -----------------------------
    // File upload (to DATABASE)
    // -----------------------------
    $file_data = null;
    $file_type = null;
    $file_name = null;

    if (!empty($_FILES['file_upload']['name'])) {

        $allowed = ['pdf', 'epub', 'docx'];
        $ext = strtolower(pathinfo($_FILES['file_upload']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = "Invalid file type. Only PDF, EPUB, DOCX allowed.";
        }

        if ($_FILES['file_upload']['size'] > 10 * 1024 * 1024) {
            $errors[] = "File too large. Max 10MB.";
        }

        if (empty($errors)) {
            $file_data = file_get_contents($_FILES['file_upload']['tmp_name']);
            $file_type = mime_content_type($_FILES['file_upload']['tmp_name']);
            $file_name = $_FILES['file_upload']['name'];
        }
    }

    // -----------------------------
    // INSERT BOOK INTO DATABASE
    // -----------------------------
    if (empty($errors)) {

        $sql = "INSERT INTO BOOK 
                (title, genre, pages, editor, release_date, file_data, file_type, file_name)
                VALUES (:title, :genre, :pages, :editor, :release_date, :file_data, :file_type, :file_name)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':title'        => $title,
            ':genre'        => $genre,
            ':pages'        => $pages,
            ':editor'       => $editor,
            ':release_date' => $release_date,
            ':file_data'    => $file_data,
            ':file_type'    => $file_type,
            ':file_name' => $file_name
        ]);

        $bookID = $pdo->lastInsertId();

        // Link author → book
        $stmt2 = $pdo->prepare("INSERT INTO AUTHOR_BOOK (ORCID, book_ID) VALUES (?, ?)");
        $stmt2->execute([$orcid, $bookID]);

        header("Location: ../author_dashboard.php?added=1");
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Title - CopyForward</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="../../css/content.css">
    <link rel="stylesheet" href="../../css/modal.css">
</head>

<body class="auth-page">

<div class="auth-wrapper">
    <div class="auth-card">

        <h1 class="auth-title">Add a New Book</h1>
        <p class="auth-subtitle">Enter the details below to publish your title</p>

        <?php foreach ($errors as $e): ?>
            <div class="auth-error"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="post" enctype="multipart/form-data">


            <div class="form-group">
                <label>Book Title</label>
                <input type="text" name="title" placeholder="Book title" required>
            </div>

            <div class="form-group">
                <label>Genre</label>
                <input type="text" name="genre" placeholder="Fantasy, Romance, Fiction...">
            </div>

            <div class="form-group">
                <label>Pages</label>
                <input type="number" name="pages" placeholder="Number of pages" required>
            </div>

            <div class="form-group">
                <label>Editor</label>
                <input type="text" name="editor" placeholder="Editor name">
            </div>

            <div class="form-group">
                <label>Release Date</label>
                <input type="date" name="release_date" required>
            </div>

            <div class="form-group">
    <label>Upload Book File (PDF/EPUB/DOCX)</label>
    <input type="file" name="file_upload" required>
</div>


            <button class="auth-btn" type="submit">Add Book</button>

        </form>

        <div class="auth-links">
            <p><a href="../author_dashboard.php">Back to Dashboard</a></p>
        </div>

    </div>
</div>

</body>
</html>



