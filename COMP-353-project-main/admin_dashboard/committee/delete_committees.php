<?php
require_once '../../database/config.php';

// Note: use 'committee_name' to match the query string
if (!isset($_GET['committee_name']) || $_GET['committee_name'] === '') {
    die('Invalid committee name.');
}

$committeeName = $_GET['committee_name'];

// Delete by primary key committee_name
$stmt = $pdo->prepare("DELETE FROM COMMITTEE WHERE committee_name = ?");
$stmt->execute([$committeeName]);

header("Location: ../admin_dashboard.php");
exit;


// Otherwise: load committee for confirmation
$stmt = $pdo->prepare("
    SELECT committee_name, description, date_established 
    FROM COMMITTEE 
    WHERE committee_name = ?
");
$stmt->execute([$committeeName]);
$committee = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$committee) {
    die('Committee not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Committee</title>
</head>
<body>
<h1>Delete Committee</h1>

<p>Are you sure you want to delete this committee?</p>

<p>
    <strong><?php echo htmlspecialchars($committee['committee_name']); ?></strong><br>
    <?php echo htmlspecialchars($committee['description']); ?><br>
    Established: <?php echo htmlspecialchars($committee['date_established']); ?>
</p>

<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="../admin_dashboard.php">Back</a>
</form>
</body>
</html>
