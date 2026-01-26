<?php
require_once '../../database/config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $committee_name   = trim($_POST['committee_name'] ?? '');
    $leader_id_raw    = trim($_POST['leader_id'] ?? '');
    $description      = trim($_POST['description'] ?? '');
    $date_established = $_POST['date_established'] ?? '';

    // Basic validation
    if ($committee_name === '') {
        $errors[] = 'Committee name is required.';
    }

    // Allow NULL leader
    $leader_id = ($leader_id_raw === '') ? null : (int)$leader_id_raw;

    // Normalize date to YYYY-MM-DD for MySQL DATE
    if ($date_established !== '') {
        $date_established = date('Y-m-d', strtotime($date_established));  // HTML date input already gives this format, but this is safe. [web:329][web:326]
    } else {
        $date_established = null;
    }

    if (!$errors) {
        try {
            $sql = "INSERT INTO COMMITTEE (committee_name, Leader_ID, description, date_established)
                    VALUES (:committee_name, :leader_id, :description, :date_established)";
            $stmt = $pdo->prepare($sql);                                        // [web:321][web:324]
            $stmt->execute([
                ':committee_name'   => $committee_name,
                ':leader_id'        => $leader_id,
                ':description'      => $description,
                ':date_established' => $date_established,
            ]);

            $success = true;
        } catch (PDOException $e) {
            $errors[] = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Committee</title>
      <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 30px auto;
            background: #f4f4f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 { color: #0a9396; }
        form p { margin-bottom: 15px; }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        input, textarea {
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
        button:hover { background-color: #0a9396; }
        a {
            margin-left: 15px;
            text-decoration: none;
            color: #005f73;
            font-weight: 600;
        }
        ul { color: red; margin-bottom: 20px; }
        p.success { color: green; margin-bottom: 20px; }
    </style>
   </head>
<body>
<h1>Create Committee</h1>

<?php if ($success): ?>
    <p style="color:green;">Committee created successfully.</p>
<?php endif; ?>

<?php if ($errors): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <p>
        <label>Committee Name:
            <input type="text" name="committee_name" required>
        </label>
    </p>

    <p>
        <label>Leader ID (member_ID, optional):
            <input type="number" name="leader_id" min="1">
        </label>
    </p>

    <p>
        <label>Description:<br>
            <textarea name="description" rows="4" cols="40"></textarea>
        </label>
    </p>

    <p>
        <label>Date Established:
            <input type="date" name="date_established">
        </label>
    </p>

    <p>
        <button type="submit">Create Committee</button>
        <a href="../admin_dashboard.php">Back</a>
    </p>
</form>
</body>
</html>
