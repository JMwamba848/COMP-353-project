<?php
require_once '../../database/config.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("DELETE FROM CHARITY WHERE charityID = ?");
$stmt->execute([$id]);

header("Location: ../admin_dashboard.php");
exit;
?>
