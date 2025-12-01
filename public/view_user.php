<?php
session_start();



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


$sql = "SELECT member_ID, firstName, lastName, email, m_password, role
        FROM MEMBERS
        WHERE member_ID = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([ $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View User</title>
</head>
<body>
<h1>View User</h1>

<p><strong>ID:</strong> <?php echo htmlspecialchars($user['member_ID']); ?></p>
<p><strong>Name:</strong> <?php echo htmlspecialchars($user['firstName'] . ' ' . $user['lastName']); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
<p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
<p><strong>Password (stored):</strong> <?php echo htmlspecialchars($user['m_password']); ?></p>

<p>
    <a href="edit_user.php?id=<?php echo $user['member_ID']; ?>">Edit</a> |
    <a href="admin_dashboard.php">Back to Dashboard</a>
</p>
</body>
</html>
