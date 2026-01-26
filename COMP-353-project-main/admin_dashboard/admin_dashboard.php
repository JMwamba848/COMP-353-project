<?php
require_once '../database/config.php';

// helper at top-level, not inside if
function generateNextOrcid(PDO $pdo): int {
    $sql = "SELECT MAX(ORCID) AS max_orcid FROM AUTHOR";
    $stmt = $pdo->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return ($row && $row['max_orcid'] !== null)
        ? ((int)$row['max_orcid'] + 1)
        : 1;
}

if (isset($_GET['approve'])) {
    $reqId = (int) $_GET['approve'];

    // 1) Load request + member info
    $sql = "SELECT ar.member_ID, ar.url, ar.linkedIn
            FROM AUTHOR_REQUESTS ar
            WHERE ar.id = ? AND ar.status = 'pending'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$reqId]);
    $req = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($req) {
        try {
            $pdo->beginTransaction();

            // 2) Generate ORCID integer
            $orcid = generateNextOrcid($pdo);

            // 3) Insert into AUTHOR using request data
            $sqlInsert = "INSERT INTO AUTHOR (ORCID, url, linkedIn, member_ID)
                          VALUES (:orcid, :url, :linkedIn, :member_ID)";
            $stmtInsert = $pdo->prepare($sqlInsert);
            $stmtInsert->execute([
                ':orcid'     => $orcid,
                ':url'       => $req['url'],
                ':linkedIn'  => $req['linkedIn'],
                ':member_ID' => $req['member_ID'],
            ]);

            // 4) Update member role
            $sqlRole = "UPDATE MEMBERS SET role = 'author' WHERE member_ID = :id";
            $stmtRole = $pdo->prepare($sqlRole);
            $stmtRole->execute([':id' => $req['member_ID']]);

            // 5) Mark request as approved
            $sqlStatus = "UPDATE AUTHOR_REQUESTS SET status = 'approved' WHERE id = :id";
            $stmtStatus = $pdo->prepare($sqlStatus);
            $stmtStatus->execute([':id' => $reqId]);

            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            // optional: log $e->getMessage()
        }
    }

    header("Location: admin_dashboard.php");
    exit;
}

// reject + stats code stays as you already have...

// --------------------
// GET DASHBOARD STATS
// --------------------

// Total downloads
$sqlDownloads = "SELECT COUNT(*) FROM DOWNLOADS";
$stmt = $pdo->query($sqlDownloads);
$totalDownloads = (int) $stmt->fetchColumn();

// Total users (role = 'user')
$sqlTotalMembers = "SELECT COUNT(*) FROM MEMBERS WHERE role = 'user'";
$stmt = $pdo->query($sqlTotalMembers);
$totalMembers = (int) $stmt->fetchColumn();

// Get all members except admin
$sqlMembers = "SELECT member_ID, firstName, lastName, email, role 
               FROM MEMBERS 
               WHERE role <> 'admin'";
$stmt = $pdo->query($sqlMembers);
$members = $stmt->fetchAll();

// Author Requests
$sqlRequests = "SELECT ar.id, ar.message, ar.status, ar.created_at, 
                       m.firstName, m.lastName, m.email, m.member_ID
                FROM AUTHOR_REQUESTS ar 
                JOIN MEMBERS m ON ar.member_ID = m.member_ID 
                ORDER BY ar.created_at DESC";
$stmtRequests = $pdo->query($sqlRequests);
$authorRequests = $stmtRequests->fetchAll();

// Pending count (compatible with older PHP)
$pendingRequests = 0;
foreach ($authorRequests as $r) {
    if ($r['status'] === 'pending') {
        $pendingRequests++;
    }
}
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


    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/content.css">
    <link rel="stylesheet" href="../css/modal.css">
    <link rel="stylesheet" href="../css/footer.css">


</head>
<body>
<div class="admin-header">
    <nav class="admin-nav">
        <h1 class="admin-title">Administrator Dashboard</h1>
        <ul class="admin-menu">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="committee/view_committees.php">View Committees</a></li>
            <li><a href="user/view_user.php">View Members</a></li>
            <li><a href="charity/view_charity.php">View Charities</a></li>
            <li><a href="../logout/logout.php">Logout</a></li>
        </ul>
    </nav>
</div>

<div class="admin-content">

    <!-- Simple stats row (optional) -->
    <section class="admin-table-section">
        <h2 class="section-title">Overview</h2>
        <p><strong>Total Downloads:</strong> <?= $totalDownloads ?></p>
        <p><strong>Total Members:</strong> <?= $totalMembers ?></p>
    </section>

    <!-- AUTHOR REQUESTS SECTION -->
    <section class="admin-table-section">
        <h2 class="section-title">
            Author Requests 
            <span class="badge"><?= $pendingRequests ?></span>
        </h2>

             <a href="../logout/logout.php" class="">Logout</a>

</div>
<link rel="stylesheet" href="../js/script.js">


        <?php if (empty($authorRequests)): ?>
            <p>No author requests.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($authorRequests as $req): ?>
                    <tr>
                        <td><?= htmlspecialchars($req['firstName'] . ' ' . $req['lastName']) ?><br>
                            <small><?= htmlspecialchars($req['email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars(substr($req['message'], 0, 50)) ?>...</td>
                        <td><?= htmlspecialchars(date('M j, Y', strtotime($req['created_at']))) ?></td>
                        <td><span class="status-<?= htmlspecialchars($req['status']) ?>">
                            <?= htmlspecialchars(ucfirst($req['status'])) ?>
                        </span></td>
                        <td>
                            <?php if ($req['status'] === 'pending'): ?>
                                <a href="admin_dashboard.php?approve=<?= (int)$req['id'] ?>" class="btn btn-small btn-green">Approve</a>
                                <a href="admin_dashboard.php?reject=<?= (int)$req['id'] ?>" class="btn btn-small btn-red">Reject</a>
                            <?php else: ?>
                                <em>No actions</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

</div>

<script src="js/script.js"></script>

</div>
<link rel="stylesheet" href="../js/script.js">

</body>
</html>
