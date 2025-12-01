<?php
session_start();
if (!isset($_SESSION['member_ID'])) {
    header('Location: login.php');
    exit;
}



$today = date("Y-m-d");

define('DB_HOST', 'evc353.encs.concordia.ca');
define('DB_USER', 'evc353_2'); // **CHANGE THIS**
define('DB_PASS', 'megafarm36'); // **CHANGE THIS**
define('DB_NAME', 'evc353_2');      // **CHANGE THIS**

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
     $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
     die("ERROR: Could not connect to the database. " . $e->getMessage());
}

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
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="content.css">
</head>
<body>
<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo">CopyForward Publishing</h1>
        <ul class="nav-menu">
            <li><a href="member_dashboard.php" class="nav-links">My Dashboard</a></li>
            <li><a href="my_downloads.php" class="nav-links">My Downloads</a></li>
            <li><a href="my_comments.php" class="nav-links">My Comments</a></li>
            <li><a href="logout.php" class="nav-links">Logout</a></li>
        </ul>
    </nav>
</div>

<div class="main">
    <div class="main-container">
        <div class="main-content">
            <h1>My Comments</h1>

            <?php if ($comments): ?>
                <ul class="comment-list">
                    <?php foreach ($comments as $c): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($c['title']); ?></strong><br>
                            <em><?php echo htmlspecialchars($c['comment_date']); ?></em><br>
                            <?php echo nl2br(htmlspecialchars($c['comment'])); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>You have not posted any comments yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
