<?php
// --- Configuration and Connection
require_once '../database/config.php';



$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['firstName'] ?? '');
    $last  = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($first === '' || $last === '' || $email === '' || $pass === '') {
        $errors[] = 'All fields are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email is not valid.';
    }
    if ($pass !== $confirm) {
    $errors[] = 'Passwords do not match.';
}

$uppercase = preg_match('@[A-Z]@', $pass);
$special   = preg_match('@[^\w]@', $pass);

if (strlen($pass) < 8 || !$uppercase || !$special) {
    $errors[] = "Password must be at least 8 characters long, 
                 contain 1 uppercase letter, 
                 and 1 special character.";
}

    if (!$errors) {
   $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);


    $sql = "INSERT INTO MEMBERS
            (firstName, lastName, email, phone_NO, birthdate, m_password,role)
            VALUES (:first, :last, :email, NULL, NULL, :pass,'user')";

    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':first' => $first,
            ':last'  => $last,
            ':email' => $email,
           ':pass'  => $hashed_pass 
        ]);
        $success = true;
    } catch (PDOException $e) {
        $errors[] = 'Could not create account (email already used).';
    }
}


}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sign Up - CopyForward</title>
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

<div class="auth-wrapper">
    <div class="auth-card">

        <h1 class="auth-title">Signup!</h1>
        <p class="auth-subtitle">Join CopyForward today</p>

        <?php if ($success): ?>
            <p class="auth-success">
                Account created!
                <a href="login.php">Go to login</a>
            </p>
        <?php else: ?>

            <?php foreach ($errors as $e): ?>
                <div class="auth-error"><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>

            <form method="post" action="signup.php">
                <div class="form-group">
                    <label>First name</label>
                    <input type="text" name="firstName" placeholder="Enter first name" required>
                </div>

                <div class="form-group">
                    <label>Last name</label>
                    <input type="text" name="lastName" placeholder="Enter last name" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label>Confirm password</label>
                    <input type="password" name="confirm" placeholder="••••••••" required>
                </div>

                <button class="auth-btn" type="submit">Create account</button>
            </form>

            <div class="auth-links">
                <p>Already have an account? <a href="login.php">Login here</a></p>
                <p><a href="../index.php">Back to home</a></p>
            </div>

        <?php endif; ?>

    </div>
</div>

<script src="../js/script.js"></script>
</body>
</html>
