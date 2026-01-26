<?php
require_once '../../database/config.php';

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
    <title>Make Author - Admin</title><style>
      body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 30px auto;
            background: #f4f4f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #0a9396;
        }
        form p {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #005f73;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }
        button:hover {
            background-color: #0a9396;
        }
        a {
            margin-left: 15px;
            text-decoration: none;
            color: #005f73;
            font-weight: 600;
        }
        ul {
            color: red;
            margin-bottom: 20px;
        }
        p.success {
            color: green;
            margin-bottom: 20px;
        }
    </style>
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
        <a href="../user/view_user.php"">Back</a>
    </p>
</form>
        <?php endif; ?>
    </section>  
</div>
<script src="js/script.js"></script>
</body>
</html>


