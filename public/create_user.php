<?php
session_start();

define('DB_HOST', 'evc353.encs.concordia.ca');
define('DB_USER', 'evc353_2'); // **CHANGE THIS**
define('DB_PASS', 'megafarm36'); // **CHANGE THIS**
define('DB_NAME', 'evc353_2');      // **CHANGE THIS**

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
     $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
     die("ERROR: Could not connect to the database. " . $e->getMessage());
}




$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['firstName'] ?? '');
    $last  = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = trim($_POST['role'] ?? 'user');
    $pass  = trim($_POST['password'] ?? '');

    if ($first === '' || $last === '' || $email === '' || $pass === '') {
        $errors[] = "First name, last name, email and password are required.";
    }

    if (!$errors) {
        $sql = "INSERT INTO MEMBERS (firstName, lastName, email, m_password, role)
                VALUES (:first, :last, :email, :pass, :role)";
        $stmt = $pdo->prepare($sql);
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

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
//            $errors[] = 'Could not create user (maybe email already used).';
// For debugging
            $errors[] = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create User</title>
</head>
<body>
<h1>Create User</h1>

<?php if ($success): ?>
    <p style="color:green;">User created successfully.</p>
<?php endif; ?>

<?php if ($errors): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $err): ?>
            <li><?php echo htmlspecialchars($err); ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <p>
        <label>First Name:
            <input type="text" name="firstName" required>
        </label>
    </p>
    <p>
        <label>Last Name:
            <input type="text" name="lastName" required>
        </label>
    </p>
    <p>
        <label>Email:
            <input type="email" name="email" required>
        </label>
    </p>
    <p>
        <label>Password:
            <input type="password" name="password" required>
        </label>
    </p>
    <p>
        <label>Role:
            <input type="text" name="role" value="member">
            <!-- or use a select if you only have 'admin'/'member' -->
        </label>
    </p>
    <p>
        <button type="submit">Create User</button>
        <a href="admin_dashboard.php">Cancel</a>
    </p>
</form>
</body>
</html>

