<?php
require_once '../database/config.php';

// Require login
if (!isset($_SESSION['member_ID'])) {
    header('Location: ../login/login.php');
    exit();
}

// Get all authors + their member info
$sql = "
    SELECT 
        A.ORCID,
        A.url,
        A.linkedin,
        A.member_ID,
        CONCAT(M.firstName, ' ', M.lastName) AS full_name
    FROM AUTHOR A
    JOIN MEMBERS M ON A.member_ID = M.member_ID
    ORDER BY M.lastName, M.firstName
";

$stmt = $pdo->query($sql);
$authors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Authors - CopyForward</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Same global styles used by other pages -->
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/content.css">

    <!-- Page-specific tweaks for Authors -->
	<style>
	    :root {
	        --bg: #1f2129;
	        --card-bg: #2a2c36;
	        --accent: #ff6b5a;
	        --text-main: #f5f5f7;
	        --muted: rgba(245, 245, 247, 0.7);
	    }

	    * {
	        box-sizing: border-box;
	    }

	    body {
	        margin: 0;
	        font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI",
	                     sans-serif;
	        background-color: var(--bg);
	        color: var(--text-main);
	    }

	    a {
	        color: var(--accent);
	        text-decoration: none;
	    }
	    a:hover {
	        text-decoration: underline;
	    }

	    /* NAVBAR – mimic member_dashboard.php */
	    .nav-header {
	        position: fixed;
	        top: 0;
	        left: 0;
	        right: 0;
	        background: var(--bg);
	        z-index: 100;
	    }

	    .nav-container {
	        max-width: 1100px;
	        margin: 0 auto;
	        padding: 1.25rem 2rem;
	        display: flex;
	        align-items: center;
	        justify-content: space-between;
	    }

	    .brand-link {
	        display: flex;
	        flex-direction: column;
	        color: var(--text-main);
	        text-decoration: none;
	    }

	    .brand-main {
	        font-weight: 700;
	        font-size: 1.4rem;
	        line-height: 1.1;
	    }

	    .brand-sub {
	        font-size: 0.9rem;
	        opacity: 0.8;
	    }

	    .nav-links {
	        display: flex;
	        gap: 3rem;
	        font-size: 0.95rem;
	    }

	    .nav-links a {
	        color: var(--text-main);
	        text-decoration: none;
	    }

	    .nav-links a.active {
	        color: var(--accent);
	        font-weight: 600;
	    }

	    .nav-links a:hover {
	        color: var(--accent);
	    }

	    /* Page layout */
	    .page-content {
	        max-width: 1100px;
	        margin: 120px auto 80px auto; /* space for fixed navbar */
	        padding: 0 2rem 3rem;
	    }

	    .page-header h1 {
	        margin: 0 0 0.25rem;
	        font-size: 2.25rem;
	    }

	    .page-header p {
	        margin: 0 0 2rem;
	        color: var(--muted);
	    }

	    /* Author cards (reuse committee styles) */
	    .committee-grid {
	        display: grid;
	        grid-template-columns: 1fr;
	        gap: 1.5rem;
	    }

	    .committee-card {
	        background: var(--card-bg);
	        border-radius: 16px;
	        padding: 1.5rem 2rem;
	        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.45);
	    }

	    .committee-card h2 {
	        margin: 0 0 0.5rem;
	        font-size: 1.3rem;
	    }

	    .meta-text {
	        margin: 0 0 0.75rem;
	        font-size: 0.9rem;
	        color: rgba(245, 245, 247, 0.75);
	    }

	    .committee-card p {
	        margin: 0.15rem 0;
	    }
	</style>
</head>
<body>

<!-- NAVBAR: same structure as member_dashboard.php -->
<header class="nav-header">
    <div class="nav-container">
        <div class="nav-left">
            <a href="../member/member_dashboard.php" class="brand-link">
                <span class="brand-main">CopyForward</span>
                <span class="brand-sub">Publishing</span>
            </a>
        </div>
        <nav class="nav-links">
            <a href="../member/member_dashboard.php">Home</a>
            <a href="../library/titles.php">Titles</a>
            <a href="../member/member_action/donate/charities.php">Charities</a>
            <a href="../member/member_action/committee/committee.php">Committees</a>
            <a href="authors.php" class="active">Authors</a>
            <a href="../logout/logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="page-content">
    <section class="page-header">
        <h1>Authors</h1>
        <p>Meet the authors who publish with CopyForward.</p>
    </section>

    <section class="committee-grid">
        <?php if (empty($authors)): ?>
            <p>No authors found.</p>
        <?php else: ?>
            <?php foreach ($authors as $author): ?>
                <article class="committee-card">
                    <h2>
                        <?php 
                        echo !empty($author['full_name']) 
                             ? htmlspecialchars($author['full_name']) 
                             : 'Author #' . htmlspecialchars($author['member_ID']); 
                        ?>
                    </h2>

                    <?php if (!empty($author['ORCID'])): ?>
                        <p class="meta-text">
                            <strong>ORCID:</strong> <?php echo htmlspecialchars($author['ORCID']); ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($author['url'])): ?>
                        <p>
                            <strong>Website:</strong>
                            <a href="<?php echo htmlspecialchars($author['url']); ?>" target="_blank" rel="noopener noreferrer">
                                <?php echo htmlspecialchars($author['url']); ?>
                            </a>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($author['linkedin'])): ?>
                        <p>
                            <strong>LinkedIn:</strong>
                            <a href="<?php echo htmlspecialchars($author['linkedin']); ?>" target="_blank" rel="noopener noreferrer">
                                <?php echo htmlspecialchars($author['linkedin']); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
<div class="auth-links">
            <p><a href="../login/author_login.php">Author login</a></p>
        </div>
</body>
</html>
