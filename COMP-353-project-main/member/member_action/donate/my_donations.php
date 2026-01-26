<?php
require_once '../../../database/config.php';

if (!isset($_SESSION['member_ID'])) {
    header("Location: ../../../login/login.php");
    exit;
}

$memberId = (int) $_SESSION['member_ID'];

$sql = "
    SELECT
        D.donationID,
        D.amount,
        D.currency,
        D.donationDate,
        D.paymentMethod,
        C.charity_name,
        B.title AS book_title
    FROM DONATION D
    JOIN ALLOCATION A ON D.donationID = A.donationID
    JOIN CHARITY C ON A.charityID = C.charityID
    LEFT JOIN BOOK B ON D.book_ID = B.book_ID
    WHERE D.member_ID = ?
    ORDER BY D.donationDate DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$memberId]);
$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Donations | CopyForward</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../../../css/styles.css">
    <link rel="stylesheet" href="../../../css/content.css">
    <link rel="stylesheet" href="../../../css/footer.css">
</head>
<body>

<!-- NAVBAR -->
<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo">CopyForward Publishing</h1>
        <ul class="nav-menu">
            <li><a href="../../member_dashboard.php" class="nav-links">Home</a></li>
            <li><a href="../../../library/titles.php" class="nav-links">Titles</a></li>
            <li><a href="charities.php" class="nav-links">Charities</a></li>
            <li><a href="../../../logout/logout.php" class="nav-links">Logout</a></li>
        </ul>
    </nav>
</div>

<!-- MAIN -->
<div class="titles-page">
    <h1 class="titles-heading">My Donations</h1>

    <?php if (empty($donations)): ?>
        <p style="color:white; text-align:center;">
            You have not made any donations yet.
        </p>
    <?php else: ?>
        <div class="titles-grid">
            <?php foreach ($donations as $donation): ?>
                <div class="title-card">
                    <h2>$<?= number_format($donation['amount'], 2) ?>
                        <?= htmlspecialchars($donation['currency']) ?></h2>

                    <p>
                        <strong>Charity:</strong>
                        <?= htmlspecialchars($donation['charity_name']) ?>
                    </p>

                    <p>
                        <strong>Book:</strong>
                        <?= $donation['book_title']
                            ? htmlspecialchars($donation['book_title'])
                            : 'General Donation'; ?>
                    </p>

                    <p>
                        <strong>Date:</strong>
                        <?= htmlspecialchars($donation['donationDate']) ?>
                    </p>

                    <p>
                        <strong>Payment:</strong>
                        <?= htmlspecialchars($donation['paymentMethod']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>



<script src="../../../js/script.js"></script>
</body>
</html>
