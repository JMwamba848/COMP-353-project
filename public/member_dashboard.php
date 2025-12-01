<?php
session_start();

// Redirect if not logged in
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

$pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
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


$memberId   = (int) $_SESSION['member_ID'];
$memberName = $_SESSION['member_name'] ?? 'Member';

// Stats
$sqlDownloads = "SELECT COUNT(*) FROM DOWNLOADS WHERE member_ID = ?";
$sqlComments  = "SELECT COUNT(*) FROM COMMENTS  WHERE member_ID = ?";
$sqlDonations = "SELECT COUNT(*) FROM DONATION  WHERE member_ID = ?";

$stmt = $pdo->prepare($sqlDownloads);
$stmt->execute([$memberId]);
$totalDownloads = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare($sqlComments);
$stmt->execute([$memberId]);
$totalComments = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare($sqlDonations);
$stmt->execute([ $memberId]);
$totalDonations = (int) $stmt->fetchColumn();

// Last 3 downloads
$sqlLast = "
    SELECT D.download_date, B.title
    FROM DOWNLOADS D
    JOIN BOOK B ON D.book_ID = B.book_ID
    WHERE D.member_ID = :mid
    ORDER BY D.download_date DESC
    LIMIT 3
";
$stmt = $pdo->prepare($sqlLast);
$stmt->execute([ $memberId]);
$lastDownloads = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - CopyForward</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/content.css">
    <link rel="stylesheet" href="css/modal.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>

<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo">CopyForward Dashboard</h1>
        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>

        <ul class="nav-menu">
           
            <li><a href="member_dashboard.php" class="nav-links">Home</a></li>
            <li><a href="books.php" class="nav-links">books</a></li>
            <li><a href="logout.php" class="nav-links">Logout</a></li>
        </ul>
    </nav>
</div>

<div class="main">
    <div class="main-container">

       
        <div class="main-content">
            <h1>Welcome, <?php echo htmlspecialchars($memberName); ?></h1>
            <p>Today is <?php echo htmlspecialchars($today); ?>. </p>

            <div class="dashboard-cards">
                <div class="card">
                    <h3>Total Downloads</h3>
                    <p><?php echo $totalDownloads; ?></p>
                    <a href="my_downloads.php" class="card-link">View downloads</a>
                </div>
                <div class="card">
                    <h3> Comments</h3>
                    <p><?php echo $totalComments; ?></p>
                    <a href="my_comments.php" class="card-link">View comments</a>
                </div>
                <div class="card">
                    <h3>Total Donations</h3>
                    <p><?php echo $totalDonations; ?></p>
                    <a href="my_donations.php" class="card-link">View donations</a>
                </div>
            </div>
        </div>

       

    </div>
</div>

</div>

<script src="js/script.js"></script>
</body>
</html>
