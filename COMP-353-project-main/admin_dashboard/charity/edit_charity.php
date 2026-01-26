<?php
require_once '../../database/config.php';

// charityID is PK in CHARITY, passed as GET
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid charity ID.");
}
$charityId = (int)$_GET['id'];

$errors = [];
$success = false;

// Load existing charity
$sql = "SELECT charityID, charity_name, url, date_established, mission, status
        FROM CHARITY
        WHERE charityID = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $charityId]);
$charity = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$charity) {
    die("Charity not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name            = trim($_POST['charity_name'] ?? '');
    $url             = trim($_POST['url'] ?? '');
    $mission         = trim($_POST['mission'] ?? '');
    $status          = trim($_POST['status'] ?? '');
    $dateEstablished = $_POST['date_established'] ?? '';

    if ($name === '') {
        $errors[] = "Charity name is required.";
    }

    if ($dateEstablished !== '') {
        $dateEstablished = date('Y-m-d', strtotime($dateEstablished));
    } else {
        $dateEstablished = null;
    }

    if (!$errors) {
        $sqlUpdate = "UPDATE CHARITY
                      SET charity_name    = :name,
                          url             = :url,
                          mission         = :mission,
                          status          = :status,
                          date_established = :date_established
                      WHERE charityID = :id";
        $params = [
            ':name'            => $name,
            ':url'             => $url,
            ':mission'         => $mission,
            ':status'          => $status,
            ':date_established'=> $dateEstablished,
            ':id'              => $charityId,
        ];

        try {
            $stmtUpdate = $pdo->prepare($sqlUpdate);
            $stmtUpdate->execute($params); // standard PDO UPDATE pattern [web:355][web:358]
            $success = true;

            // refresh data
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $charityId]);
            $charity = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $errors[] = "Could not update charity.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Charity</title>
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
<h1>Edit Charity</h1>

<?php if ($success): ?>
    <p class="success">Charity updated successfully.</p>
<?php endif; ?>

<?php if ($errors): ?>
    <ul>
        <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <p>
        <label>Charity Name:
            <input type="text" name="charity_name"
                   value="<?= htmlspecialchars($charity['charity_name']); ?>" required>
        </label>
    </p>

    <p>
        <label>Website URL:
            <input type="url" name="url"
                   value="<?= htmlspecialchars($charity['url']); ?>">
        </label>
    </p>

    <p>
        <label>Date Established:
            <input type="date" name="date_established"
                   value="<?= htmlspecialchars($charity['date_established']); ?>">
        </label>
    </p>

    <p>
        <label>Mission:
            <textarea name="mission" rows="4"><?= htmlspecialchars($charity['mission']); ?></textarea>
        </label>
    </p>

    <p>
        <label>Status:
            <input type="text" name="status"
                   value="<?= htmlspecialchars($charity['status']); ?>">
        </label>
    </p>

    <p>
        <button type="submit">Save Changes</button>
        <a href="view_charity.php">Cancel</a>
    </p>
</form>
</body>
</html>
