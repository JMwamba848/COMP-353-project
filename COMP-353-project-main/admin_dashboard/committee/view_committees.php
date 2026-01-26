<?php
require_once '../../database/config.php';

// Total downloads
$sqlDownloads = "SELECT COUNT(*) FROM DOWNLOADS";
$stmt = $pdo->query($sqlDownloads);
$totalDownloads = (int)$stmt->fetchColumn();

// Total committees
$sqlTotalCommittees = "SELECT COUNT(*) FROM COMMITTEE";
$stmt = $pdo->query($sqlTotalCommittees);
$totalCommittees = (int)$stmt->fetchColumn();

// Get all committees
$sqlCommittees = "SELECT committee_name, Leader_ID, description, date_established
                  FROM COMMITTEE";
$stmt = $pdo->query($sqlCommittees);
$committees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Committees - CopyForward</title>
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
            <li><a href="create_committees.php">Create Committee</a></li>
            <li><a href="../../logout/logout.php">Logout</a></li>
        </ul>
    </nav>
</div>

<div class="admin-content">

    <section class="admin-stats">
        <h2 class="section-title">Statistics</h2>
        <p><strong>Total Downloads:</strong> <?= $totalDownloads; ?></p>
        <p><strong>Total Committees:</strong> <?= $totalCommittees; ?></p>
    </section>

    <section class="admin-table-section">
        <h2 class="section-title">Committees</h2>

        <table class="admin-table">
            <tr>
                <th>Committee Name</th>
                <th>Leader ID</th>
                <th>Description</th>
                <th>Date Established</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($committees as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['committee_name']); ?></td>
                    <td><?= htmlspecialchars($c['Leader_ID']); ?></td>
                    <td><?= htmlspecialchars($c['description']); ?></td>
                    <td><?= htmlspecialchars($c['date_established']); ?></td>
                    <td class="admin-actions">
                        <a href="edit_committees.php?committee_name=<?= urlencode($c['committee_name']) ?>" class="btn-small">Edit</a>
                        <a href="delete_committees.php?committee_name=<?= urlencode($c['committee_name']) ?>" class="btn-small delete-btn">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

</div>

<script src="../../js/script.js"></script>
</body>
</html>
