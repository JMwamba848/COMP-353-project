<?php
require_once '../../../database/config.php';

if (!isset($_SESSION['member_ID'])) {
    header("Location: ../../../login/login.php");
    exit;
}

$memberId = (int) $_SESSION['member_ID'];

$sql = "
    SELECT B.title, D.download_date
    FROM DOWNLOADS D
    JOIN BOOK B ON D.book_ID = B.book_ID
    WHERE D.member_ID = ?
    ORDER BY D.download_date DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$memberId]);
$downloads = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Downloads | CopyForward</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../../../css/styles.css">
    <link rel="stylesheet" href="../../../css/content.css">
    <link rel="stylesheet" href="../../../css/footer.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>

<!--  NAVBAR -->
<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo">
            <a href="../../member_dashboard.php"
               style="color: inherit; text-decoration: none;">
                <i class="fa-solid fa-book-open-reader"></i>
                CopyForward Publishing
            </a>
        </h1>

        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>

        <ul class="nav-menu">
            <li><a href="../../../library/titles.php" class="nav-links">Titles</a></li>
            <li><a href="../donate/charities.php" class="nav-links">Charities</a></li>
            <li><a href="../../member_dashboard.php" class="nav-links">Dashboard</a></li>
            <li><a href="../../../logout/logout.php" class="nav-links">Logout</a></li>
        </ul>
    </nav>
</div>

<!--  CONTENT -->
<div class="titles-page">
    <h1 class="titles-heading">My Downloads</h1>

    <?php if (empty($downloads)): ?>
        <p style="color:white; text-align:center;">
            You have not downloaded any books yet.
        </p>
    <?php else: ?>
        <div class="titles-grid">
            <?php foreach ($downloads as $d): ?>
                <div class="title-card">
                    <h2><?= htmlspecialchars($d['title']) ?></h2>
                    <p>
                        <strong>Downloaded on:</strong>
                        <?= htmlspecialchars($d['download_date']) ?>
                    </p>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>



<script src="../../../js/script.js"></script>
</body>
</html>
