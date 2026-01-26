<?php
require_once '../../database/config.php';

// committee_name is PK in COMMITTEE, passed as GET
if (!isset($_GET['committee_name']) || $_GET['committee_name'] === '') {
    die("Invalid committee identifier.");
}
$committeeName = $_GET['committee_name'];

$errors = [];
$success = false;

// Load existing committee
$sql = "SELECT committee_name, Leader_ID, description, date_established
        FROM COMMITTEE
        WHERE committee_name = :name";
$stmt = $pdo->prepare($sql);
$stmt->execute([':name' => $committeeName]);
$committee = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$committee) {
    die("Committee not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName         = trim($_POST['committee_name'] ?? '');
    $leaderIdRaw     = trim($_POST['leader_id'] ?? '');
    $description     = trim($_POST['description'] ?? '');
    $dateEstablished = $_POST['date_established'] ?? '';

    if ($newName === '') {
        $errors[] = "Committee name is required.";
    }

    $leaderId = ($leaderIdRaw === '') ? null : (int)$leaderIdRaw;

    if ($dateEstablished !== '') {
        $dateEstablished = date('Y-m-d', strtotime($dateEstablished));
    } else {
        $dateEstablished = null;
    }

    if (!$errors) {
        $sqlUpdate = "UPDATE COMMITTEE
                      SET committee_name = :new_name,
                          Leader_ID      = :leader_id,
                          description    = :description,
                          date_established = :date_established
                      WHERE committee_name = :old_name";
        $params = [
            ':new_name'        => $newName,
            ':leader_id'       => $leaderId,
            ':description'     => $description,
            ':date_established'=> $dateEstablished,
            ':old_name'        => $committeeName,
        ];

        try {
            $stmtUpdate = $pdo->prepare($sqlUpdate);
            $stmtUpdate->execute($params);  // standard PDO UPDATE pattern [web:355][web:358]
            $success = true;

            // refresh displayed data and key (in case name changed)
            $committeeName = $newName;
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':name' => $committeeName]);
            $committee = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $errors[] = "Could not update committee.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Committee</title>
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
<h1>Edit Committee</h1>

<?php if ($success): ?>
    <p class="success">Committee updated successfully.</p>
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
        <label>Committee Name:
            <input type="text" name="committee_name"
                   value="<?= htmlspecialchars($committee['committee_name']); ?>" required>
        </label>
    </p>

    <p>
        <label>Leader ID (member_ID, optional):
            <input type="number" name="leader_id"
                   value="<?= htmlspecialchars($committee['Leader_ID']); ?>">
        </label>
    </p>

    <p>
        <label>Description:
            <textarea name="description" rows="4"><?= htmlspecialchars($committee['description']); ?></textarea>
        </label>
    </p>

    <p>
        <label>Date Established:
            <input type="date" name="date_established"
                   value="<?= htmlspecialchars($committee['date_established']); ?>">
        </label>
    </p>

    <p>
        <button type="submit">Save Changes</button>
        <a href="view_committees.php">Back</a>
    </p>
</form>
</body>
</html>
