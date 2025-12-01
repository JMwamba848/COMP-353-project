<?php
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
        $errors[] = 'Could not create account (maybe email already used).';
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
    <link rel = "stylesheet" href = "css/styles.css">
    <link rel = "stylesheet" href = "css/content.css">
    <link rel = "stylesheet" href = "css/modal.css">
    <link rel = "stylesheet" href = "css/footer.css">
    
    

</head>
</head>
<body>
<h1>Sign Up</h1>

<?php if ($success): ?>
    <p>Account created! <a href="login.php">Go to login</a></p>
<?php else: ?>
    <?php foreach ($errors as $e): ?>
        <p style="color:red;"><?php echo htmlspecialchars($e); ?></p>
    <?php endforeach; ?>

    <form method="post" action="signup.php">
        <label>First name:
            <input type="text" name="firstName" required>
        </label><br>

        <label>Last name:
            <input type="text" name="lastName" required>
        </label><br>

        <label>Email:
            <input type="email" name="email" required>
        </label><br>

        <label>Password:
            <input type="password" name="password" required>
        </label><br>

        <label>Confirm password:
            <input type="password" name="confirm" required>
        </label><br>

        <button type="submit">Create account</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
   <p> back to home page <a href="index.php"> HOME</a></p>

<?php endif; ?>
<script src="js/script.js"></script>
</body>
</html>
