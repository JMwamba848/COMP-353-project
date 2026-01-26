<?php
require_once '../database/config.php';

// ===========================
// FETCH BOOK TITLES
// ===========================
$sql = "SELECT book_ID, title, genre, pages, editor, release_date
        FROM BOOK
        ORDER BY release_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$books = $stmt->fetchAll();

// ===========================
// FLASH MESSAGE FOR REPORTS
// ===========================
$reportMessage = '';
if (isset($_GET['reported'])) {
    $reportMessage = 'Thank you, your report has been submitted.';
} elseif (isset($_GET['reported_error'])) {
    $reportMessage = 'There was an error submitting your report.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Titles | CopyForward Publishing</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/content.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/modal.css">
    

</head>
<body>

<!-- NAVBAR -->
<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo">
            <a href="<?php echo isset($_SESSION['member_ID']) 
                ? '../member/member_dashboard.php' 
                : '../index.php'; ?>" 
               style="color: inherit; text-decoration: none;">
                <i class="fa-solid fa-book-open-reader"></i>CopyForward Publishing
            </a>
        </h1>

        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>

        <ul class="nav-menu">
            <li><a href="titles.php" class="nav-links">Titles</a></li>
            <li><a href="../member/member_action/donate/charities.php" class="nav-links">Charities</a></li>

            <?php if (isset($_SESSION['member_ID'])): ?>
                <li><a href="../member/member_dashboard.php" class="nav-links">Home</a></li>
                <li><a href="../logout/logout.php" class="nav-links">Logout</a></li>
            <?php else: ?>
                <li><a href="../login/login.php" class="nav-links">Login</a></li>
                <li><a href="../login/signup.php" class="nav-links nav-links-btn">Sign Up!</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</div>





<!-- MAIN CONTENT -->
<div class="titles-page">

<!-- Show to the user download state -->
<?php if (isset($_GET['download'])): ?>
    <p style="color: lightgreen; text-align: center;">
        Download successful
    </p>
<?php endif; ?>



<?php if (isset($_GET['error'])): ?>
    <p style="color: #f9433d; text-align: center;">
        <?= htmlspecialchars($_GET['error']) ?>
    </p>
<?php endif; ?>

<?php if (isset($_GET['donation'])): ?>
    <p style="color: lightgreen; text-align: center;">
         Thank you for your donation!
    </p>
<?php endif; ?>

<?php if ($reportMessage): ?>
    <p style="color:#4caf50; text-align:center; margin-top:1rem;">
        <?= htmlspecialchars($reportMessage) ?>
    </p>
<?php endif; ?>

    <h1 class="titles-heading">Available Titles</h1>

    <?php if (empty($books)): ?>
        <p style="color:white; text-align:center;">
            No titles have been published yet.
        </p>
    <?php else: ?>
        <div class="titles-grid">
            <?php foreach ($books as $book): ?>
                <div class="title-card">
    <h2><?= htmlspecialchars($book['title']) ?></h2>

    <p><strong>Genre:</strong> <?= htmlspecialchars($book['genre'] ?? 'N/A') ?></p>
    <p><strong>Pages:</strong> <?= htmlspecialchars($book['pages'] ?? 'N/A') ?></p>
    <p><strong>Editor:</strong> <?= htmlspecialchars($book['editor'] ?? 'N/A') ?></p>

    <!--  View comments (everyone) -->
    <a href="../member/member_action/comment/comments.php?book_ID=<?= $book['book_ID'] ?>" class="view-btn">
        View Comments
    </a>


   <?php if (isset($_SESSION['member_ID'])): ?>

        <a href="../member/member_action/comment/comments.php?book_ID=<?= $book['book_ID'] ?>#make-comment"
           class="donate-btn">
            Make Comment
        </a>
    <?php else: ?>
        <p class="login-msg">
            Login to comment
        </p>
    <?php endif; ?>

    <!--  Download  -->
    <?php if (isset($_SESSION['member_ID'])): ?>
        <form action="../member/member_action/download/download.php" method="post">
            <input type="hidden" name="book_ID" value="<?= $book['book_ID'] ?>">
            <button type="submit" class="download-btn">Download</button>
        </form>
    <?php endif; ?>

                    <?php if (isset($_SESSION['member_ID'])): ?>
                    <form action="../member/member_action/donate/charities.php" method="GET">
                         <input type="hidden" name="book_ID" value="<?= $book['book_ID'] ?>">
                         <button type="submit" class="donate-btn">Donate</button>
                    </form>
                    <?php endif; ?>
    <?php if (isset($_SESSION['member_ID'])): ?>
        <form action="../member/member_action/report/report.php" method="post">
            <input type="hidden" name="book_ID" value="<?= $book['book_ID'] ?>">
            <button type="submit" class="donate-btn">Report</button>
        </form>
    <?php endif; ?>


                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>


