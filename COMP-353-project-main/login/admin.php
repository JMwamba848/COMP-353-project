<?php
$today = date("Y-m-d");
require_once '../database/config.php';

// --- CRUD Operations ---
$error = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $sql = "SELECT member_ID, firstName, lastName, m_password, role
            FROM MEMBERS
            WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
 if ($user && password_verify($pass, $user['m_password']))  {
      
  if ($user['role'] !== 'admin') {

            $error = "Access denied. You are not an admin.";

        } else {

            $_SESSION['member_ID']   = $user['member_ID'];
            $_SESSION['member_name'] = $user['firstName'] . ' ' . $user['lastName'];
            $_SESSION['role']        = 'admin';

            header("Location: ../admin_dashboard/admin_dashboard.php");
            exit;
        }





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
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/content.css">
    <link rel="stylesheet" href="../css/modal.css">
    <link rel="stylesheet" href="../css/footer.css">
</head>
<body class="auth-page">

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

<div class="auth-wrapper">
    <div class="auth-card">

        <h1 class="auth-title">Admin Login</h1>
        <p class="auth-subtitle">Sign in to the admin dashboard</p>

        <?php if (!empty($error)): ?>
            <div class="auth-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="admin.php">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="admin@example.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button class="auth-btn" type="submit">Log In</button>
        </form>

        <div class="auth-links">
            <p><a href="../logout/login.php">Back to user login</a></p>
        </div>
<div class="auth-links">
             <p><a href="../index.php">Back to home page</a></p>
         </div>


    </div>
</div>

<script src="../js/script.js"></script>
</body>
</html>
