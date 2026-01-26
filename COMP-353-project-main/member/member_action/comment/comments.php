<?php
require_once '../../../database/config.php';

$bookId = isset($_GET['book_ID']) ? (int)$_GET['book_ID'] : 0;
if ($bookId <= 0) {
    die("Invalid book");
}

/* Get book title */
$stmt = $pdo->prepare("SELECT title FROM BOOK WHERE book_ID = ?");
$stmt->execute([$bookId]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$book) {
    die("Book not found");
}

/* Handle comment submission */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['member_ID'])) {
    $comment = trim($_POST['comment']);

    if ($comment !== '') {
        $sql = "INSERT INTO COMMENTS (book_ID, member_ID, comment, comment_date)
                VALUES (?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $bookId,
            $_SESSION['member_ID'],
            $comment
        ]);

        header("Location: comments.php?book_ID=$bookId");
        exit;
    }
}

/* Fetch comments */
$sql = "
    SELECT C.comment, C.comment_date,
           M.firstName, M.lastName
    FROM COMMENTS C
    JOIN MEMBERS M ON C.member_ID = M.member_ID
    WHERE C.book_ID = ?
    ORDER BY C.comment_date DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$bookId]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Comments – <?= htmlspecialchars($book['title']) ?></title>
    <link rel="stylesheet" href="../../../css/styles.css">
    <link rel="stylesheet" href="../../../css/content.css">
    <link rel="stylesheet" href="../../../css/modal.css">
</head>
<body class="auth-page">

<div class="auth-wrapper">
    <div class="auth-card" style="padding:2rem 2.5rem; max-width:650px;">

        <!-- Title -->
        <h1 class="auth-title" style="margin-bottom:0.3rem;">Comments</h1>
        <p class="auth-subtitle" style="margin-bottom:1.5rem;">
            for “<?= htmlspecialchars($book['title']) ?>”
        </p>

        <!-- Comment Form -->
        <?php if (isset($_SESSION['member_ID'])): ?>
            <form method="post" style="margin-bottom:2rem;">
                <div class="form-group">
                    <label style="font-weight:600;">Your Comment</label>
                  <textarea 
    name="comment"
    placeholder="Write your comment here..."
    required
    style="
        height:120px;
        resize:none;
        border-radius:8px;
        padding:12px;
        font-size:1rem;
        width:100%;
        box-sizing:border-box;
    "
></textarea>
                </div>

                <button class="auth-btn" type="submit" style="margin-top:0.5rem;">
                    Post Comment
                </button>
            </form>
        <?php else: ?>
            <div class="auth-error" style="text-align:center;">
                <a href="../../../login/login.php">Login</a> to make a comment.
            </div>
        <?php endif; ?>

        <!-- Divider -->
        <hr style="margin: 1.5rem 0; opacity:0.2;">

        <!-- Comment List -->
        <h2 class="auth-title" style="font-size:1.3rem; margin-bottom:1rem;">
            Recent Comments
        </h2>

        <?php if (empty($comments)): ?>
            <p class="auth-subtitle" style="text-align:center; margin-bottom:1rem;">
                No comments yet. Be the first!
            </p>
        <?php else: ?>

            <?php foreach ($comments as $c): ?>
                <div 
                    style="
                        background:#f0f2f5;
                        padding:1rem 1.2rem;
                        border-radius:10px;
                        margin-bottom:1rem;
                        box-shadow:0 1px 3px rgba(0,0,0,0.1);
                    "
                >
                    <div style="display:flex; justify-content:space-between;">
                        <strong style="color:#333; font-size:1.05rem;">
                            <?= htmlspecialchars($c['firstName'].' '.$c['lastName']) ?>
                        </strong>

                        <span style="color:#666; font-size:0.8rem;">
                            <?= htmlspecialchars($c['comment_date']) ?>
                        </span>
                    </div>

                    <p style="margin-top:0.5rem; color:#444; line-height:1.4;">
                        <?= nl2br(htmlspecialchars($c['comment'])) ?>
                    </p>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>

        <div class="auth-links" style="margin-top:1rem;">
            <p><a href="../../../library/titles.php">← Back to Titles</a></p>
        </div>

    </div>
</div>
