<?php
require_once '../database/config.php';
if ( empty($_SESSION['orcid'])) {
    header('Location: ../author/author_dashboard.php');
    exit;
}

$orcid = $_SESSION['orcid'];


// Fetch author basic info
$sqlAuthor = "SELECT M.firstName, M.lastName, A.ORCID
              FROM MEMBERS M
              JOIN AUTHOR A ON M.member_ID = A.member_ID
              WHERE A.ORCID = ?";
$stmt = $pdo->prepare($sqlAuthor);
$stmt->execute([$orcid]);
$author = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$author) {
    die('Author not found.');
}

// Fetch books for this author
$sqlBooks = "SELECT B.book_ID, B.title, B.genre, B.pages, B.editor, B.release_date
             FROM BOOK B
             JOIN AUTHOR_BOOK AB ON B.book_ID = AB.book_ID
             WHERE AB.ORCID = ?
             ORDER BY B.title";
$stmt = $pdo->prepare($sqlBooks);
$stmt->execute([$orcid]);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Author Dashboard - CopyForward</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/content.css">
    <link rel="stylesheet" href="../css/modal.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body class="auth-page">

<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo">
            <a href="index.php" style="color: inherit; text-decoration: none;">
                <i class="fa-solid fa-book-open-reader"></i>
                CopyForward Publishing
            </a>
        </h1>
        <div class="navbar-right">
            <span class="nav-user">
                <?= htmlspecialchars($author['firstName'] . ' ' . $author['lastName']); ?>
            </span>
            <a href="../logout/logout.php" class="btn-small">logout</a>
        </div>
    </nav>
</div>

<div class="admin-content"><!-- reuse admin styles -->

    <section class="admin-stats">
        <h2 class="section-title">Author Overview</h2>
        <p><strong>Name:</strong> <?= htmlspecialchars($author['firstName'] . ' ' . $author['lastName']); ?></p>
        <p><strong>ORCID:</strong> <?= htmlspecialchars($author['ORCID']); ?></p>
        <p><strong>Total Books:</strong> <?= count($books); ?></p>
    </section>

    <section class="">
        <h2 class="section-title">Your Books</h2>

        <a href="author_action/add_title.php" class="auth-btn" style="margin-bottom:1.5rem; display:inline-block;">
    + Add New Title
</a>


        <?php if (empty($books)): ?>
            <p>You have no books linked yet.</p>
        <?php else: ?>
            <table class="admin-table">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Genre</th>
                    <th>Pages</th>
                    <th>Editor</th>
                    <th>Release date</th>
                </tr>
                <?php foreach ($books as $b): ?>
                    <tr>
                        <td><?= htmlspecialchars($b['book_ID']); ?></td>
                        <td><?= htmlspecialchars($b['title']); ?></td>
                        <td><?= htmlspecialchars($b['genre']); ?></td>
                        <td><?= htmlspecialchars($b['pages']); ?></td>
                        <td><?= htmlspecialchars($b['editor']); ?></td>
                        <td><?= htmlspecialchars($b['release_date']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </section>
 

</div>

<script src="../js/script.js"></script>
</body>
</html>
