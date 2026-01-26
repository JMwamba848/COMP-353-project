<?php
require_once '../../database/config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['firstName'] ?? '');
    $last  = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = $_POST['role'] ?? 'user';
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

    if (!$errors) {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        $sql = "INSERT INTO MEMBERS (firstName, lastName, email, m_password, role)
                VALUES (:first, :last, :email, :pass, :role)";
        $stmt = $pdo->prepare($sql);

        try {
            $stmt->execute([
                ':first' => $first,
                ':last'  => $last,
                ':email' => $email,
                ':pass'  => $hashed_pass,
                ':role'  => $role
            ]);
            $success = true;
        } catch (PDOException $e) {
            $errors[] = 'User could not be created (email may already exist).';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create User - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="../../css/content.css">
    <link rel="stylesheet" href="../../css/modal.css">
    <link rel="stylesheet" href="../../css/footer.css">
</head>

<body class="auth-page">

<div class="auth-wrapper">
    <div class="auth-card">

        <h1 class="auth-title">Create User</h1>
        <p class="auth-subtitle">Admin user creation</p>

        <?php if ($success): ?>
            <p class="auth-success">
                User created successfully.
                <br>
                <a href="../admin_dashboard.php">Back to dashboard</a>
            </p>
        <?php else: ?>

            <?php foreach ($errors as $e): ?>
                <div class="auth-error"><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>

            <form method="post">
                <div class="form-group">
                    <label>First name</label>
                    <input type="text" name="firstName" required>
                </div>

                <div class="form-group">
                    <label>Last name</label>
                    <input type="text" name="lastName" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>Confirm password</label>
                    <input type="password" name="confirm" required>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <button class="auth-btn" type="submit">Create User</button>
            </form>

            <div class="auth-links">
                <p><a href="../admin_dashboard.php">Cancel</a></p>
            </div>

        <?php endif; ?>

    </div>
</div>

<script src="../../js/script.js"></script>
</body>
</html>
