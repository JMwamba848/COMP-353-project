<?php

require_once '../../../database/config.php';

// Must be logged in
if (!isset($_SESSION['member_ID'])) {
    die("Unauthorized access.");
}

if (!isset($_POST['book_ID'])) {
    die("Invalid request.");
}

$member_ID = (int) $_SESSION['member_ID'];
$book_ID   = (int) $_POST['book_ID'];

// -------------------------------------
// 1. Fetch file from BOOK table
// -------------------------------------
$sql = "SELECT file_data, file_type, file_name
        FROM BOOK
        WHERE book_ID = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$book_ID]);
$book = $stmt->fetch();

if (!$book) {
    header("Location: ../../../library/titles.php?error=Book not found");
    exit;
}

if (empty($book['file_data'])) {
    header("Location: ../../../library/titles.php?error=No downloadable file available");
    exit;
}

// -------------------------------------
// 2. Insert into DOWNLOADS (trigger handles limits)
// -------------------------------------
try {
    $stmt = $pdo->prepare("INSERT INTO DOWNLOADS (member_ID, book_ID) VALUES (?, ?)");
    $stmt->execute([$member_ID, $book_ID]);
} catch (PDOException $e) {
    // Trigger message returned here
    header("Location: ../../../library/titles.php?error=" . urlencode($e->getMessage()));
    exit;
}

// -------------------------------------
// 3. Send file to browser
// -------------------------------------
header("Content-Type: " . $book['file_type']);
header("Content-Disposition: attachment; filename=\"" . $book['file_name'] . "\"");
header("Content-Length: " . strlen($book['file_data']));

echo $book['file_data'];
exit;


