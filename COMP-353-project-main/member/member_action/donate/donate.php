<?php
require_once '../../../database/config.php';

if (!isset($_SESSION['member_ID'])) {
    header("Location: ../../../login/login.php");
    exit;
}

if (!isset($_GET['charityID'])) {
    die("Invalid request.");
}

$charityID = (int) $_GET['charityID'];

// Fetch charity details
$stmt = $pdo->prepare("SELECT charity_name, mission FROM CHARITY WHERE charityID = ?");
$stmt->execute([$charityID]);
$charity = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$charity) {
    die("Charity not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donate to <?= htmlspecialchars($charity['charity_name']) ?></title>
    <link rel="stylesheet" href="../../../css/styles.css">
    <link rel="stylesheet" href="../../../css/content.css">
</head>
<body>

<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo">CopyForward Publishing</h1>
        <ul class="nav-menu">
            <li><a href="../../member_dashboard.php" class="nav-links">Home</a></li>
            <li><a href=".../../../library/titles.php" class="nav-links">Titles</a></li>
            <li><a href="charities.php" class="nav-links">Charities</a></li>
            <li><a href="../../../logout/logout.php" class="nav-links">Logout</a></li>
        </ul>
    </nav>
</div>

<div class="donation-wrapper">
    <div class="donation-card">
        <h1 class="donation-title">
            Donate to <?= htmlspecialchars($charity['charity_name']) ?>
        </h1>
        <?php if (!empty($charity['mission'])): ?>
            <p class="donation-subtitle">
                <?= htmlspecialchars($charity['mission']) ?>
            </p>
        <?php else: ?>
            <p class="donation-subtitle">
                Your support helps this charity continue its work.
            </p>
        <?php endif; ?>

        <form action="process_donation.php" method="POST">
            <input type="hidden" name="charityID" value="<?= $charityID ?>">
            <input type="hidden" name="currency" value="USD">

            <div class="form-group">
                <label for="amount">Donation Amount ($)</label>
                <input
                    type="number"
                    id="amount"
                    name="amount"
                    step="0.01"
                    min="1"
                    placeholder="e.g. 10.00"
                    required
                >
            </div>

            <div class="form-group">
                <label for="paymentMethod">Payment Method</label>
                <select id="paymentMethod" name="paymentMethod" required>
                    <option value="">Select a method</option>
                    <option value="credit-card">Credit Card</option>
                    <option value="paypal">PayPal</option>
                </select>
            </div>

            <button type="submit" class="donate-submit">
                 Donate Now
            </button>
        </form>
    </div>
</div>

</body>
</html>
