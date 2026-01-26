<?php
require_once '../../../database/config.php';

// Require login
if (!isset($_SESSION['member_ID'])) {
    header('Location: ../../../login/login.php');
    exit;
}

$memberId = (int) $_SESSION['member_ID'];
$message  = '';

// =============================
// Handle join / leave actions
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action        = $_POST['action'] ?? '';
    $committeeName = $_POST['committee_name'] ?? '';

    // Basic sanity check
    if ($committeeName !== '') {
        if ($action === 'join') {
            // Insert membership if not already present
            $sql = "
                INSERT INTO COMMITTEE_MEMBERS (committee_name, member_ID, role, date_joined)
                SELECT :cname, :mid, 'member', CURRENT_DATE
                WHERE NOT EXISTS (
                    SELECT 1
                    FROM COMMITTEE_MEMBERS
                    WHERE committee_name = :cname AND member_ID = :mid
                )
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':cname' => $committeeName,
                ':mid'   => $memberId
            ]);
            $message = 'You have joined this committee.';
        } elseif ($action === 'leave') {
            $sql = "
                DELETE FROM COMMITTEE_MEMBERS
                WHERE committee_name = :cname AND member_ID = :mid
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':cname' => $committeeName,
                ':mid'   => $memberId
            ]);
            $message = 'You have left this committee.';
        }
    }
}

// =============================
// Fetch all committees
// =============================
$sqlAll = "
    SELECT committee_name, Leader_ID, description, date_established
    FROM COMMITTEE
    ORDER BY committee_name
";
$stmtAll = $pdo->prepare($sqlAll);
$stmtAll->execute();
$committees = $stmtAll->fetchAll(PDO::FETCH_ASSOC);

// =============================
// Fetch committees for this member
// =============================
$sqlMine = "
    SELECT committee_name
    FROM COMMITTEE_MEMBERS
    WHERE member_ID = :mid
";
$stmtMine = $pdo->prepare($sqlMine);
$stmtMine->execute([':mid' => $memberId]);
$myCommitteeRows = $stmtMine->fetchAll(PDO::FETCH_ASSOC);

$myCommitteeNames = [];
foreach ($myCommitteeRows as $row) {
    $myCommitteeNames[] = $row['committee_name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Committees | CopyForward</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../../../css/styles.css">
    <link rel="stylesheet" href="../../../css/content.css">
    <link rel="stylesheet" href="../../../css/hero.css">
    <link rel="stylesheet" href="../../../css/service.css">
    <link rel="stylesheet" href="../../../css/footer.css">
</head>
<body>

<!-- NAVBAR (modelled after your other pages) -->
<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo">
            <a href="<?php echo isset($_SESSION['member_ID'])
                ? '../../member_dashboard.php'
                : '../../../index.php'; ?>"
               style="color: inherit; text-decoration: none;">
                CopyForward Publishing
            </a>
        </h1>

        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>

        <ul class="nav-menu">
            <li><a href="../../../library/titles.php" class="nav-links">Titles</a></li>
            <li><a href="../donate/charities.php" class="nav-links">Charities</a></li>
            <li><a href="committee.php" class="nav-links active">Committees</a></li>

            <?php if (isset($_SESSION['member_ID'])): ?>
                <li><a href="../../member_dashboard.php" class="nav-links">Home</a></li>
                <li><a href="../../../logout/logout.php" class="nav-links">Logout</a></li>
            <?php else: ?>
                <li><a href="../../../login/login.php" class="nav-links">Login</a></li>
                <li><a href="../../../login/signup.php" class="nav-links nav-links-btn">Sign Up!</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</div>

<div class="main">
    <div class="main-container">
        <div class="main-content">
            <h1>Committees</h1>

            <?php if ($message): ?>
                <p style="color: lightgreen;"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <?php if (empty($committees)): ?>
                <p>No committees have been defined yet.</p>
            <?php else: ?>
                <div class="titles-grid">
                    <?php foreach ($committees as $c): ?>
                        <div class="titles-card">
                            <h2><?php echo htmlspecialchars($c['committee_name']); ?></h2>

                            <?php if (!empty($c['description'])): ?>
                                <p><?php echo nl2br(htmlspecialchars($c['description'])); ?></p>
                            <?php endif; ?>

                            <?php if (!empty($c['date_established'])): ?>
                                <p><small>Established:
                                    <?php echo htmlspecialchars($c['date_established']); ?>
                                </small></p>
                            <?php endif; ?>

                            <?php
                                $isMember = in_array($c['committee_name'], $myCommitteeNames, true);
                            ?>

                            <form method="post" style="margin-top: 10px;">
                                <input type="hidden" name="committee_name"
                                       value="<?php echo htmlspecialchars($c['committee_name']); ?>">

                                <?php if ($isMember): ?>
                                    <p><em>You are a member of this committee.</em></p>
                                    <button type="submit" name="action" value="leave">
                                        Leave Committee
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="action" value="join">
                                        Join Committee
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="../../../js/script.js"></script>
</body>
</html>
