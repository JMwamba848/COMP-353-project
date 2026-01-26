<?php
require_once '../../../database/config.php';

if (!isset($_SESSION['member_ID'])) {
    die("Unauthorized.");
}

if (!isset($_POST['charityID'], $_POST['amount'], $_POST['paymentMethod'], $_POST['currency'])) {
    die("Invalid submission.");
}

$member_ID  = (int) $_SESSION['member_ID'];
$charity_ID = (int) $_POST['charityID'];
$amount     = (float) $_POST['amount'];
$method     = $_POST['paymentMethod'];
$currency   = $_POST['currency'];

if ($amount <= 0) {
    die("Invalid donation amount.");
}


try {
    $pdo->beginTransaction();

    
    $stmt = $pdo->prepare("
        INSERT INTO DONATION
            (amount, member_ID, book_ID, donationDate, paymentMethod, currency)
        VALUES
            (?, ?, NULL, CURDATE(), ?, ?)
    ");
    $stmt->execute([
        $amount,
        $member_ID,
        $method,
        $currency
    ]);

    $donationID = $pdo->lastInsertId();

    // Link donation fully to this charity
    $stmt = $pdo->prepare("
        INSERT INTO ALLOCATION (donationID, charityID, percentage)
        VALUES (?, ?, 100)
    ");
    $stmt->execute([$donationID, $charity_ID]);

    $pdo->commit();

    header("Location: charities.php?donation=success");
    exit;

} catch (PDOException $e) {
    $pdo->rollBack();
    die("Donation failed: " . $e->getMessage());
}

