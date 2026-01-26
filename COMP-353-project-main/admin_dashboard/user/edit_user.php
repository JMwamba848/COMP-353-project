<?php
// Optional admin check here
require_once '../../database/config.php';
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

try {
     $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
     die("ERROR: Could not connect to the database. " . $e->getMessage());
}


$errors = [];
$success = false;

// Load existing user
$sql = "SELECT member_ID, firstName, lastName, email, m_password, role
        FROM MEMBERS
        WHERE member_ID = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['firstName'] ?? '');
    $last  = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = trim($_POST['role'] ?? '');
    $pass  = trim($_POST['password'] ?? '');

    if ($first === '' || $last === '' || $email === '') {
        $errors[] = "First name, last name and email are required.";
    }

    if (!$errors) {
        // If password field is non-empty, update it; otherwise keep current
        if ($pass !== '') {
            $m_password = $pass; 
            $sqlUpdate = "UPDATE MEMBERS
                          SET firstName = :first,
                              lastName  = :last,
                              email     = :email,
                              role      = :role,
                              m_password = :pass
                          WHERE member_ID = :id";
            $params = [
                ':first' => $first,
                ':last'  => $last,
                ':email' => $email,
                ':role'  => $role,
                ':pass'  => $m_password,
                ':id'    => $userId
            ];
        } else {
            $sqlUpdate = "UPDATE MEMBERS
                          SET firstName = :first,
                              lastName  = :last,
                              email     = :email,
                              role      = :role
                          WHERE member_ID = :id";
            $params = [
                ':first' => $first,
                ':last'  => $last,
                ':email' => $email,
                ':role'  => $role,
                ':id'    => $userId
            ];
        }

        try {
            $stmtUpdate = $pdo->prepare($sqlUpdate);
            $stmtUpdate->execute($params);
            if ($role === 'author' && $user['role'] !== 'author') {

    // Check if AUTHOR already exists
    $check = $pdo->prepare("SELECT * FROM AUTHOR WHERE member_ID = :id");
    $check->execute([':id' => $userId]);

    if ($check->rowCount() === 0) {

        // Generate a simple placeholder ORCID (nnnn-nnnn-nnnn-nnnX)
        function generateOrcid() {
            $digits = "";
            for ($i = 0; $i < 15; $i++) {
                $digits .= rand(0, 9);
            }

            // Add hyphens XXXX-XXXX-XXXX-XXXX
            return substr($digits,0,4)."-".
                   substr($digits,4,4)."-".
                   substr($digits,8,4)."-".
                   substr($digits,12,4);
        }

        $orcid = generateOrcid();

        // Insert new AUTHOR record
        $insertAuthor = $pdo->prepare("
            INSERT INTO AUTHOR (ORCID, url, linkedIn, member_ID)
            VALUES (:orcid, '', '', :member_id)
        ");

        $insertAuthor->execute([
            ':orcid'      => $orcid,
            ':member_id'  => $userId
        ]);
    }
}
            $success = true;

            // refresh displayed data
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $errors[] = "Could not update user (maybe duplicate email).";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body><style>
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
<h1>Edit User</h1>

<?php if ($success): ?>
    <p style="color:green;">User updated successfully.</p>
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
            <input type="text" name="firstName"
                   value="<?php echo htmlspecialchars($user['firstName']); ?>" required>
        </label>
    </p>
    <p>
        <label>Last Name:
            <input type="text" name="lastName"
                   value="<?php echo htmlspecialchars($user['lastName']); ?>" required>
        </label>
    </p>
    <p>
        <label>Email:
            <input type="email" name="email"
                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </label>
    </p>
    <p>
        <label>Role:
            <input type="text" name="role"
                   value="<?php echo htmlspecialchars($user['role']); ?>">
        </label>
    </p>
    <p>
        <label>New Password (leave blank to keep current):
            <input type="password" name="password">
        </label>
    </p>
    <p>
        <button type="submit">Save Changes</button>
        <a href="../admin_dashboard.php">Back</a>
    </p>
</form>
</body>
</html>
