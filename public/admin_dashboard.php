<?php
session_start();

// Redirect if not admin
if (!isset($_SESSION['member_ID']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin.php');
    exit;
}

$error = "";
$today = date("Y-m-d");

define('DB_HOST', 'evc353.encs.concordia.ca');
define('DB_USER', 'evc353_2');
define('DB_PASS', 'megafarm36');
define('DB_NAME', 'evc353_2');

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
     $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
     die("ERROR: Could not connect to the database. " . $e->getMessage());
}


// --------------------
// GET DASHBOARD STATS
// --------------------

// Total downloads
$sqlDownloads = "SELECT COUNT(*) FROM DOWNLOADS";
$stmt = $pdo->query($sqlDownloads);
$totalDownloads = (int)$stmt->fetchColumn();

// Total users (not admin)
$sqlTotalMembers = "SELECT COUNT(*) FROM MEMBERS WHERE role = 'user'";
$stmt = $pdo->query($sqlTotalMembers);
$totalMembers = (int)$stmt->fetchColumn();

// Get all members
$sqlMembers = "SELECT member_ID, firstName, lastName, email,m_password FROM MEMBERS WHERE role = 'user'";
$stmt = $pdo->query($sqlMembers);
$members = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CopyForward</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/content.css">
    <link rel="stylesheet" href="css/modal.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="">
    <nav class="">
        <h1>Administrator Dashboard</h1>

       
    </nav>
</div>

<div class="">

    <h2>Statistics</h2>
    <p><strong>Total Downloads:</strong> <?php echo $totalDownloads; ?></p>
    <p><strong>Total Members:</strong> <?php echo $totalMembers; ?></p>

    <h2>All Members</h2>
    <table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($members as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['member_ID']); ?></td>
            <td><?= htmlspecialchars($m['firstName'].' '.$m['lastName']); ?></td>
            <td><?= htmlspecialchars($m['email']); ?></td>
            <td><?= htmlspecialchars($m['m_password']); ?></td>

            <td>
                <a href="view_user.php?id=<?= $m['member_ID'] ?>" class="btn-small">View</a>
                <a href="edit_user.php?id=<?= $m['member_ID'] ?>" class="btn-small">Edit</a>
                <a href="delete_user.php?id=<?= $m['member_ID'] ?>" class="btn-small delete-btn">Delete</a>
            </td>
        
            </tr>
          


    <?php endforeach; ?>
</table>
            <a href="create_user.php" class="">Create User</a>
             <a href="logout.php" class="">Logout</a>

</div>
<link rel="stylesheet" href="js/script.js">

</body>
</html>
