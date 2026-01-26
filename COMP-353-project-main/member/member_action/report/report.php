<?php
require_once '../../../database/config.php';

// Must be logged in to report
if (!isset($_SESSION['member_ID'])) {
    header('Location: ../../../login/login.php');
    exit;
}

// Only accept POST from the Report button
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../../library/titles.php');
    exit;
}

$memberId = (int) $_SESSION['member_ID'];
$bookId   = isset($_POST['book_ID']) ? (int) $_POST['book_ID'] : null;

// If no book_ID came through, just go back with an error flag
if (!$bookId) {
    header('Location: ../../../library/titles.php?reported_error=1');
    exit;
}

// REPORTS table columns (from your screenshot):
// 1. report_ID (PK, AUTO_INCREMENT)
// 2. member_ID (int, NOT NULL)
// 3. committee_name (varchar(50), NOT NULL)
// 4. report_date (date, NULL)
// 5. description (text, NULL)

// We'll just store a simple label + book info
$committeeName = 'Plagiarism';
$description   = 'Issue reported for book ID ' . $bookId;

try {
    $sql = "
        INSERT INTO REPORTS (member_ID, committee_name, report_date, description)
        VALUES (:member_ID, :committee_name, CURDATE(), :description)
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':member_ID'      => $memberId,
        ':committee_name' => $committeeName,
        ':description'    => $description
    ]);

    // On success, go back to titles with success flag
    header('Location: ../../../library/titles.php?reported=1');
    exit;

} catch (PDOException $e) {
    // On error, go back with error flag
       header('Location: ../../../library/titles.php?reported_error=1');
       exit;
    
    
}
