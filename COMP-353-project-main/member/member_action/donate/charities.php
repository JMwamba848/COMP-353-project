<?php
require_once '../../../database/config.php';

// Require login
if (!isset($_SESSION['member_ID'])) {
    header("Location: ../../../login/login.php");
    exit;
}

// Fetch charities
$sql = "SELECT charityID, charity_name, mission, url 
        FROM CHARITY
        ORDER BY charity_name";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$charities = $stmt->fetchAll(PDO::FETCH_ASSOC);
$book_ID = isset($_GET['book_ID']) ? (int)$_GET['book_ID'] : null;   // Donation is tied to a book

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Charities | CopyForward</title>
    <link rel="stylesheet" href="../../../css/styles.css">
    <link rel="stylesheet" href="../../../css/content.css">
    <link rel="stylesheet" href="../../../css/footer.css">
</head>
<body>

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

<div class="titles-page">
    <h1 class="titles-heading">Choose a Charity to Support</h1>

    <?php if (isset($_GET['donation'])): ?>
        <p style="color: lightgreen; text-align:center; margin-bottom:1rem;">
            Thank you for your donation!
        </p>
    <?php endif; ?>

    <?php if (empty($charities)): ?>
        <p style="color:white; text-align:center;">
            No charities have been added yet.
        </p>
    <?php else: ?>
        <div class="titles-grid">
            <?php foreach ($charities as $charity): ?>
                <div class="title-card">
                    <h2><?= htmlspecialchars($charity['charity_name']) ?></h2>

                    <?php if (!empty($charity['mission'])): ?>
                        <p><?= nl2br(htmlspecialchars($charity['mission'])) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($charity['url'])): ?>
                        <p>
                            <a href="<?= htmlspecialchars($charity['url']) ?>" 
                               target="_blank" 
                               class="card-link">
                               Visit website
                            </a>
                        </p>
                    <?php endif; ?>

    <form action="process_donation.php" method="POST">
        <input type="hidden" name="charityID" value="<?= $charity['charityID'] ?>">

            <?php if ($book_ID): ?>
        <input type="hidden" name="book_ID" value="<?= $book_ID ?>">
            <?php endif; ?>

        <div class="form-group">
            <label>Amount ($)</label>
            <input
                type="number"
                name="amount"
                step="0.01"
                min="1"
                placeholder="10.00"
                required
            >
        </div>

        <div class="form-group">
            <label>Payment Method</label>
            <select name="paymentMethod" required>
                <option value="credit-card">Credit Card</option>
                <option value="paypal">PayPal</option>
            </select>
        </div>

        <input type="hidden" name="currency" value="USD">

        <button type="submit" class="donate-btn">
            Donate
        </button>
    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
