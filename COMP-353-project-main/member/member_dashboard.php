<?php
require_once '../database/config.php';

if (!isset($_SESSION['member_ID'])) {
    header("Location: ../login/login.php");
    exit;
}

$memberId   = (int) $_SESSION['member_ID'];
$memberName = $_SESSION['member_name'] ?? 'Member';

// Stats
$sqlDownloads = "SELECT COUNT(*) FROM DOWNLOADS WHERE member_ID = ?";
$sqlComments  = "SELECT COUNT(*) FROM COMMENTS WHERE member_ID = ?";
$sqlDonations = "SELECT COUNT(*) FROM DONATION WHERE member_ID = ?";

$sqlrole = "SELECT role FROM MEMBERS WHERE member_ID = ?";
$stmt = $pdo->prepare($sqlrole);
$stmt->execute([$memberId]);  // Current logged-in user
$memberole = $stmt->fetch();  // Single row now


$stmt = $pdo->prepare($sqlDownloads);
$stmt->execute([$memberId]);
$totalDownloads = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare($sqlComments);
$stmt->execute([$memberId]);
$totalComments = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare($sqlDonations);
$stmt->execute([$memberId]);
$totalDonations = (int) $stmt->fetchColumn();

$today = date('F j, Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CopyForward Publishing</title>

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

<!-- NAVBAR (SAME AS INDEX) -->
<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo"><i class="fa-solid fa-book-open-reader"></i>CopyForward</h1>

        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>

        <ul class="nav-menu">
            <li><a href="member_dashboard.php" class="nav-links">Home</a></li>
            <li><a href="../library/titles.php" class="nav-links">Titles</a></li>
            <li><a href="member_action/donate/charities.php" class="nav-links">Charities</a></li>
           <li><a href="../author/authors.php" class="nav-links">Authors</a></li>
            <li><a href="../logout/logout.php" class="nav-links">Logout</a></li>
        </ul>
    </nav>
</div>

<!-- MAIN / HERO SECTION (REUSED STYLE) -->
<div class="main">
    <div class="main-container">
        <div class="main-content">
            <h1>Welcome back, <?= htmlspecialchars($memberName) ?></h1>
            
            <p>Today is <?= $today ?></p>

            <div style="margin-top: 2rem;">
                <p><strong>Total Downloads:</strong> <?= $totalDownloads ?></p>
                <p><strong>Comments:</strong> <?= $totalComments ?></p>
                <p><strong>Donations:</strong> <?= $totalDonations ?></p>
            </div>

            <button class="main-btn">

                <a href="../library/titles.php">Explore Titles</a>

            </button>
            <button class="main-btn">
                    <?php if (!array_column($memberole, 'role') || !in_array('author', array_column($memberole, 'role'))): ?>
                         <a href="../author/request_author.php">Become Author</a>
                  <?php endif; ?><br>

               

            </button>

                        



        </div>

        <div class="main-img-container">
            <img src="../Images/Pic_1.svg" alt="" id="main-img">
        </div>
    </div>
</div>

<!-- OPTIONAL: SERVICES (REUSED) -->
<div class="services">
    <h1>Your Actions</h1>
    <div class="services__wrapper">
        <div class="services__card">
            <h2>Downloads</h2>
            <p>View what you've downloaded</p>
            <a href="member_action/download/my_downloads.php"><button>View</button></a>
        </div>

        <div class="services__card">
            <h2>Donations</h2>
            <p>Your contribution history</p>
            <a href="member_action/donate/my_donations.php"><button>View</button></a>
        </div>

        <div class="services__card">
            <h2>Comments</h2>
            <p>Your engagement</p>
            <a href="member_action/comment/my_comments.php"><button>View</button></a>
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

