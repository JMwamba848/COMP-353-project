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
    SELECT D.download_date, B.title, B.genre
    FROM DOWNLOADS D
    JOIN BOOK B ON D.book_ID = B.book_ID
    WHERE D.member_ID = ?
    ORDER BY D.download_date DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([ $memberId]);
$downloads = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Downloads - CopyForward</title>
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
            <li><a href="books.php" class="nav-links">books</a></li>
            <li><a href="logout.php" class="nav-links">Logout</a></li>
        </ul>
    </nav>
</div>

<div class="main">
    <div class="main-container">
        <div class="main-content">
            <h1>My Downloads</h1>

            <?php if ($downloads): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Genre</th>
                            <th>Downloaded On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($downloads as $d): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($d['title']); ?></td>
                                <td><?php echo htmlspecialchars($d['genre']); ?></td>
                                <td><?php echo htmlspecialchars($d['download_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>You have not downloaded any titles yet.</p>
                <button><a href="title.php" class="nav-links">Download</a></button>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
