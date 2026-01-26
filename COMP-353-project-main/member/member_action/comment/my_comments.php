<?php

require_once '../../../databse/config.php';


$today = date("Y-m-d");

$memberId = (int) $_SESSION['member_ID'];

$sql = "
    SELECT C.comment_date, C.comment, B.title
    FROM COMMENTS C
    JOIN BOOK B ON C.book_ID = B.book_ID
    WHERE C.member_ID = ?
    ORDER BY C.comment_date DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([ $memberId]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Comments - CopyForward</title>
    <link rel="stylesheet" href="../../../css/styles.css">
    <link rel="stylesheet" href="../../../css/content.css">
</head>
<body>
<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo">CopyForward Publishing</h1>
        <ul class="nav-menu">
            <li><a href="../../member_dashboard.php" class="nav-links">My Dashboard</a></li>
            <li><a href="../download/my_downloads.php" class="nav-links">My Downloads</a></li>
            <li><a href="my_comments.php" class="nav-links">My Comments</a></li>
            <li><a href="../../../logout/logout.php" class="nav-links">Logout</a></li>
        </ul>
    </nav>
</div>

<div class="main">
    <div class="titles-page">
    <h1 class="titles-heading">My Comments</h1>

    <?php if ($comments): ?>
        <div class="titles-grid">
            <?php foreach ($comments as $c): ?>
                <div class="title-card">
                    <h2><?= htmlspecialchars($c['title']) ?></h2>

                    <p>
                        <?= nl2br(htmlspecialchars($c['comment'])) ?>
                    </p>

                    <p class="login-msg">
                        <?= htmlspecialchars($c['comment_date']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="login-msg" style="text-align:center;">
            You have not posted any comments yet.
        </p>
    <?php endif; ?>
</div>

</div>
</body>
</html>
