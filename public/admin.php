<?php
session_start();



$today = date("Y-m-d");
// --- Configuration and Connection (from previous tutorial) ---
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

            header("Location: admin_dashboard.php");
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
    <link rel = "stylesheet" href = "css/styles.css">
    <link rel = "stylesheet" href = "css/content.css">
    <link rel = "stylesheet" href = "css/modal.css">
    <link rel = "stylesheet" href = "css/footer.css">
</head>
<body>
<h1>Login</h1>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post" action="admin.php">
    <label>Email:
        <input type="email" name="email" required>
    </label><br>

    <label>Password:
        <input type="password" name="password" required>
    </label><br>

    <button type="submit">Login</button>
</form>

<p>No account? <a href="signup.php">Back</a></p>
 <script src = "js/cript.js"></script>
</body>
</html>
