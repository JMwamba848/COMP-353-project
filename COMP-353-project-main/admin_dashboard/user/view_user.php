<?php
require_once '../../database/config.php';


// --------------------
// GET DASHBOARD STATS
// --------------------

// Total downloads
$sqlDownloads = "SELECT COUNT(*) FROM DOWNLOADS";
$stmt = $pdo->query($sqlDownloads);
$totalDownloads = (int)$stmt->fetchColumn();

// Total users (not admin)
$sqlTotalMembers = "SELECT COUNT(*) FROM MEMBERS WHERE role = 'user' OR role = 'author'";
$stmt = $pdo->query($sqlTotalMembers);
$totalMembers = (int)$stmt->fetchColumn();

// Get all members
$sqlMembers = "SELECT member_ID, firstName, lastName, email,role FROM MEMBERS WHERE role <> 'admin'";
$stmt = $pdo->query($sqlMembers);
$members = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CopyForward</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="../../css/content.css">
    <link rel="stylesheet" href="../../css/modal.css">
    <link rel="stylesheet" href="../../css/footer.css">

    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    
<div class="admin-header">
    <nav class="admin-nav">
        <h1 class="admin-title">Administrator Dashboard</h1>
        <ul class="admin-menu">
            <li><a href="../admin_dashboard.php">Dashboard</a></li>
          <li><a href="create_user.php">Create User</a></li>
            <li><a href="../../logout/logout.php">Logout</a></li>
        </ul>
    </nav>
</div>






<div class="admin-content">

    <section class="admin-stats">
        <h2 class="section-title">Statistics</h2>
        <p><strong>Total Downloads:</strong> <?= $totalDownloads; ?></p>
        <p><strong>Total Members:</strong> <?= $totalMembers; ?></p>
    </section>

    <section class="admin-table-section">
        <h2 class="section-title">All Members</h2>

        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= htmlspecialchars($m['member_ID']); ?></td>
                    <td><?= htmlspecialchars($m['firstName'].' '.$m['lastName']); ?></td>
                    <td><?= htmlspecialchars($m['email']); ?></td>
                    <td><?= htmlspecialchars($m['role']); ?></td>
                    <td class="admin-actions">
                          <?php if ($m['role']!="author"): ?>
                        <a href="make_author.php?id=<?= $m['member_ID'] ?>" class="btn-small">Make Author</a>
                         <?php endif; ?>
                        <a href="edit_user.php?id=<?= $m['member_ID'] ?>" class="btn-small">Edit</a>
                        <a href="delete_user.php?id=<?= $m['member_ID'] ?>" class="btn-small delete-btn">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

</div>
           
</div>
<link rel="stylesheet" href="../../js/script.js">

</body>
</html>
