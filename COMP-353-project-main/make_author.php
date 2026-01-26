<?php
require_once 'config.php';

// 1. Get user ID from URL
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid user ID.");
}
$userId = (int) $_GET['id'];


$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

// 3. Load existing user
$sql = "SELECT member_ID, firstName, lastName FROM MEMBERS WHERE member_ID = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found with ID: $userId");
}


$errors = [];
$success = false;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orcid = trim($_POST['orcid'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $linkedIn = trim($_POST['linkedIn'] ?? '');
    
    if ($orcid === '' || $url === '' || $linkedIn === '') {
        $errors[] = "ORCID, URL and LinkedIn are required.";
    }
    
 if (strlen($orcid) != 5) {
    $errors[] = "ORCID must be exactly 5 characters";
}
    
    if (!$errors) {
        try {
            // 1. Insert AUTHOR record
            $sql = "INSERT INTO AUTHOR (ORCID, url, linkedIn, member_ID) 
                    VALUES (:orcid, :url, :linkedIn, :member_ID)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':orcid' => $orcid,
                ':url' => $url,
                ':linkedIn' => $linkedIn,
                ':member_ID' => $userId
            ]);
            
            // 2. Update MEMBER role to 'author'
            $sqlUpdate = "UPDATE MEMBERS 
                          SET role = 'author'
                          WHERE member_ID = :id";
            $stmtUpdate = $pdo->prepare($sqlUpdate);
            $stmtUpdate->execute([':id' => $userId]);
            
            $success = true;
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $errors[] = 'ORCID already exists.';
            } else {
                $errors[] = 'Author could not be created: ' . $e->getMessage();
            }
        }
    }
}

?>

<!DOCTYPE html> 
<html lang="en">
<head>          
    <title>Make Author - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/content.css">
    <link rel="stylesheet" href="css/modal.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>  
<div class="admin-header">
    <nav class="admin-nav">
        <h1 class="admin-title">Administrator </h1>
        <ul class="admin-menu">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="view_user.php">View Members</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</div>      
<div class="admin-content">
    <section class="admin-table-section">
        <h2 class="section-title">Make Author</h2>

        <?php if ($success): ?>
            <p class="auth-success">
                Author created successfully.
                <br>
                <a href="view_user.php">Back to Members</a>
            </p>
        <?php else: ?>

            <?php foreach ($errors as $e): ?>
                <p class="auth-error"><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
          <form method="post">
    <p>
        <label>Member ID: <?= htmlspecialchars($user['member_ID']) ?></label>
    </p>
    <p>
        <label>Name: <?= htmlspecialchars($user['firstName'] . ' ' . $user['lastName']) ?></label>
    </p>
    <p>
        <label>ORCID (required):</label>
        <input type="text" name="orcid" value="<?= htmlspecialchars($_POST['orcid'] ?? '') ?>" 
               placeholder="XXXXX" maxlength="5" required>
        <small>Format: 00000</small>
    </p>
    <p>
        <label>Website URL:</label>
        <input type="url" name="url" value="<?= htmlspecialchars($_POST['url'] ?? '') ?>" required>
    </p>
    <p>
        <label>LinkedIn URL:</label>
        <input type="url" name="linkedIn" value="<?= htmlspecialchars($_POST['linkedIn'] ?? '') ?>" required>
    </p>
    <p>
        <button type="submit">Make Author</button>
        <a href="admin_dashboard.php">Cancel</a>
    </p>
</form>
        <?php endif; ?>
    </section>  
</div>
<script src="js/script.js"></script>
</body>
</html>


