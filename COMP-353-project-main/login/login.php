<?php
$today = date("Y-m-d");
require_once '../database/config.php';

// --- CRUD Operations ---

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

   $sql = "SELECT member_ID, firstName, lastName, m_password, role
        FROM MEMBERS
        WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
 if ($user && password_verify($pass, $user['m_password'])) {

    $_SESSION['member_ID'] = $user['member_ID'];
    $_SESSION['member_name'] = $user['firstName'] . ' ' . $user['lastName'];
    $_SESSION['role'] = $user['role'];
      // If author, load ORCID and store it in session
    if ($user['role'] === 'author') {
        $sqlOrcid = "SELECT ORCID FROM AUTHOR WHERE member_ID = ?";
        $stmtOrcid = $pdo->prepare($sqlOrcid);
        $stmtOrcid->execute([$user['member_ID']]);
        $authorRow = $stmtOrcid->fetch(PDO::FETCH_ASSOC);

        if ($authorRow) {
            $_SESSION['orcid'] = $authorRow['ORCID'];
        } else {
            // No AUTHOR row yet – fallback to normal member
            $_SESSION['role'] = 'user';
        }
    }

    // AUTHENTICATION MATRIX
    switch ($user['role']) {
        case 'admin':
            header('Location: ../admin_dashboard/admin_dashboard.php');
            break;

        case 'author':
            header('Location: ../author/author_dashboard.php');
            break;

        default: // user / member
            header('Location: ../member/member_dashboard.php');
            break;
    }
    exit;

} else {
    $error = 'Invalid email or password.';
}

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  
    <title>Login - CopyForward</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel = "stylesheet" href = "../css/styles.css">
    <link rel = "stylesheet" href = "../css/content.css">
    <link rel = "stylesheet" href = "../css/modal.css">
    <link rel = "stylesheet" href = "../css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

</head>
<body class="auth-page">

<!-- NAVBAR (same as other pages, optional but recommended) -->
<div class="nav-container">
    <nav class="navbar">
        <h1 id="navbar-logo">
            <a href="../index.php" style="color: inherit; text-decoration: none;">
                <i class="fa-solid fa-book-open-reader"></i>
                CopyForward Publishing
            </a>
        </h1>
    </nav>
</div>

<!-- LOGIN PAGE -->
<div class="auth-wrapper">
    <div class="auth-card">

        <h1 class="auth-title">Welcome Back</h1>
        <p class="auth-subtitle">Log in to your CopyForward account</p>

        <?php if (!empty($error)): ?>
            <div class="auth-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="you@example.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button class="auth-btn">Log In</button>
        </form>

        <div class="auth-links">
            <p>No account? <a href="signup.php">Sign up</a></p>
            <p><a href="admin.php">Admin login</a></p>
        </div>

    </div>
</div>

<script src="../js/script.js"></script>
</body>


</html>
