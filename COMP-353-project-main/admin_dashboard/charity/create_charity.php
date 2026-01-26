<?php
require_once '../../database/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['charity_name'] ?? '');
    $mission = trim($_POST['mission'] ?? '');
    $url     = trim($_POST['url'] ?? '');

    $sql = "INSERT INTO CHARITY (charity_name, mission, url)
            VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql); // standard PDO insert pattern [web:317][web:324]
    $stmt->execute([$name, $mission, $url]);

    header("Location: view_charity.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Charity - CopyForward</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="../../css/content.css">
    <link rel="stylesheet" href="../../css/modal.css">
    <link rel="stylesheet" href="../../css/footer.css">
</head>
<body class="auth-page">

<div class="admin-header">
    <nav class="admin-nav">
        <h1 class="admin-title">Administrator </h1>
        <ul class="admin-menu">
            <li><a href="../admin_dashboard.php">Dashboard</a></li>
            <li><a href="view_charity.php">Charities</a></li>
            <li><a href="../../logout/logout.php">Logout</a></li>
        </ul>
    </nav>
</div>

<div class="admin-content">
    <section class="admin-table-section">
        <h2 class="section-title">Create Charity</h2>

        <form method="post" class="auth-form">
            <div class="form-group">
                <label>Charity Name</label>
                <input type="text" name="charity_name" placeholder="Charity Name" required>
            </div>

            <div class="form-group">
                <label>Mission</label>
                <textarea name="mission" rows="4" placeholder="Describe the mission" required></textarea>
            </div>

            <div class="form-group">
                <label>Website URL</label>
                <input type="url" name="url" placeholder="https://example.org">
            </div>

            <button class="auth-btn" type="submit">Create Charity</button>
        </form>
    </section>
</div>

<script src="../../js/script.js"></script>
</body>
</html>
