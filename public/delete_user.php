<?php
session_start();

// Optional admin check here

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid user ID.");
}
$userId = (int) $_GET['id'];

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






// If coming via POST, actually delete; if via GET, show confirm
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "DELETE FROM MEMBERS WHERE member_ID = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    header("Location: admin_dashboard.php");
    exit;
}

// Load user name for confirmation
$sql = "SELECT member_ID, firstName, lastName, email
        FROM MEMBERS
        WHERE member_ID = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete User</title>
</head>
<body>
<h1>Delete User</h1>

<p>Are you sure you want to delete this user?</p>

<p>
    <strong><?php echo htmlspecialchars($user['firstName'] . ' ' . $user['lastName']); ?></strong><br>
    <?php echo htmlspecialchars($user['email']); ?>
</p>

<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="admin_dashboard.php">Cancel</a>
</form>
</body>
</html>
