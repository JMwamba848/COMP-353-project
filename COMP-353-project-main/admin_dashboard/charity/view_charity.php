<?php
require_once '../../database/config.php';

// Total downloads
$sqlDownloads = "SELECT COUNT(*) FROM DOWNLOADS";
$stmt = $pdo->query($sqlDownloads);
$totalDownloads = (int)$stmt->fetchColumn();

// Total charities
$sqlTotalCharities = "SELECT COUNT(*) FROM CHARITY";
$stmt = $pdo->query($sqlTotalCharities);
$totalCharities = (int)$stmt->fetchColumn();

// Get all charities
$sqlCharities = "SELECT charityID, charity_name, url, date_established, mission, status
                 FROM CHARITY";
$stmt = $pdo->query($sqlCharities);
$charities = $stmt->fetchAll(PDO::FETCH_ASSOC);  // standard PDO pattern [web:376][web:379]
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Charities - CopyForward</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="../../css/content.css">
    <link rel="stylesheet" href="../../css/modal.css">
    <link rel="stylesheet" href="../../css/footer.css">
</head>
<body>

<div class="admin-header">
    <nav class="admin-nav">
        <h1 class="admin-title">Administrator </h1>
        <ul class="admin-menu">
            <li><a href="../admin_dashboard.php">Dashboard</a></li>
            <li><a href="create_charity.php">Create Charity</a></li>
            <li><a href="../../logout/lologout.php">Logout</a></li>
        </ul>
    </nav>
</div>

<div class="admin-content">

    <section class="admin-stats">
        <h2 class="section-title">Statistics</h2>
        <p><strong>Total Downloads:</strong> <?= $totalDownloads; ?></p>
        <p><strong>Total Charities:</strong> <?= $totalCharities; ?></p>
    </section>

    <section class="admin-table-section">
        <h2 class="section-title">All Charities</h2>

        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>URL</th>
                <th>Date Established</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($charities as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['charityID']); ?></td>
                    <td><?= htmlspecialchars($c['charity_name']); ?></td>
                    <td><?= htmlspecialchars($c['url']); ?></td>
                    <td><?= htmlspecialchars($c['date_established']); ?></td>
                    <td><?= htmlspecialchars($c['status']); ?></td>
                    <td class="admin-actions">
                        <a href="edit_charity.php?id=<?= $c['charityID'] ?>" class="btn-small">Edit</a>
                        <a href="delete_charity.php?id=<?= $c['charityID'] ?>" class="btn-small delete-btn">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

</div>

<script src="../../js/script.js"></script>
</body>
</html>
