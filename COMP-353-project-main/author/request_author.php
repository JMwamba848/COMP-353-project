<?php
require_once '../database/config.php';

if (!isset($_SESSION['member_ID'])) {
    header("Location: login.php");
    exit;
}

$memberId   = (int) $_SESSION['member_ID'];
$memberName = $_SESSION['member_name'] ?? 'Member';

$errors  = [];
$success = false;

// DB connection (if not already created in config.php)
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url      = trim($_POST['url'] ?? '');
    $linkedIn = trim($_POST['linkedIn'] ?? '');
    $message  = trim($_POST['message'] ?? '');

    if ( $url === '' || $linkedIn === '' || strlen($message) < 10) {
        $errors[] = " URL, LinkedIn and a short message are required.";
    }

    if (!$errors) {
        $sql = "INSERT INTO AUTHOR_REQUESTS (member_ID, url, linkedIn, status)
                VALUES (?, ?, ?, 'pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$memberId, $url, $linkedIn]);
        $success = true;
    }
}

// Optional: check last request status
$sql = "SELECT status FROM AUTHOR_REQUESTS WHERE member_ID = ? ORDER BY created_at DESC LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([$memberId]);
$existing = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Author Status - CopyForward</title>
   
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/content.css">
    <link rel="stylesheet" href="../css/hero.css">
    <link rel="stylesheet" href="../css/service.css">
    <link rel="stylesheet" href="../css/footer.css">
    
</head>
<body>


<div class="main">
    <div class="main-container">
        <div class="main-content">
            <h1>Request to Become an Author</h1>
            <p>Hi <?= htmlspecialchars($memberName) ?>, please fill in your author information.</p>

            <?php if ($success): ?>
                <p style="color:green;">Request sent! Admin will review.</p>
            <?php elseif (!empty($existing)): ?>
                <p  style="color:red;">Status of last request: <?= htmlspecialchars(ucfirst($existing['status'])) ?></p>
            <?php endif; ?>

            <?php if ($errors): ?>
                <ul style="color:red;">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="POST">
                
                <p>
                    <label>Website URL:</label>
                    <input type="url" name="url" value="<?= htmlspecialchars($_POST['url'] ?? '') ?>" required>
                </p>
                <p>
                    <label>LinkedIn URL:</label>
                    <input type="url" name="linkedIn" value="<?= htmlspecialchars($_POST['linkedIn'] ?? '') ?>" required>
                </p>
                <p>
                    <label>Why do you want to be an author?</label>
                    <textarea name="message" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                </p>
                <button type="submit">Send Request</button>
            </form>

            <p style="margin-top:15px;">
               <button class="main-btn">  <a href="../member/member_dashboard.php"> Back to Dashboard</a></button>
            </p>
        </div>
    </div>
</div>
<div class="footer__container">
        <div class="footer__links">

            <!---About us footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>About Us</h2>
                    <a href="#">How it works</a>
                    <a href="#">Careers</a>
                    <a href="#">Mission & Vision</a>
                    <a href="#">FAQ's</a>
                </div>
            </div>

            <!---Contact us footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>Contact Us</h2>
                    <a href="#">Contact Us</a>
                    <a href="#">report an issue</a>
                    <a href="#">Help Center</a>
                </div>
            </div>

            <!---contribution footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>Contribution</h2>
                    <a href="member_action/committee/committee.php">Join a comittee</a>
                    <a href="#">Submit Research</a>
                    <a href="#">Become a reviewer</a>
                </div>
            </div>

            <!---Social Media footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>Social Media</h2>
                    <a href="#">Instagram</a>
                    <a href="#">Youtube</a>
                    <a href="#">X(Twitter)</a>
                </div>
            </div>
        </div>

        <div class="social__media">
            <div class="social__media--wrap">
                <div class="footer__logo">
                    <a href="/" id="footer__logo"><i class="fa-solid fa-book-open-reader"></i>CFP</a>
                </div>

                <p class="website__right">CFP 2025. All rights reserved</p>

                <div class="social__icons">
                    <a href="/" class="social__icon--link" target = "_blank">
                        <i class="fab fa-facebook"></i>
                    </a>

                     <a href="/" class="social__icon--link" target = "_blank">
                        <i class="fab fa-instagram"></i>
                    </a>

                     <a href="/" class="social__icon--link" target = "_blank">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

<script src="../js/script.js"></script>
</body>
</html>
