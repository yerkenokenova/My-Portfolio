<?php
session_start();                                    // always first

/* ─────────────── 1. Access control ─────────────── */
if (($_SESSION['role'] ?? '') !== 'member') {       // only members
    header('Location: ../login.php');
    exit;
}
$member_id = (int)$_SESSION['user_id'];             // we need this later

require_once __DIR__ . '/../db_connect.php';        // adjust path if needed

$message = '';

/* ─────────────── 2. Handle form post ───────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $restaurant_id = (int)($_POST['restaurant_id'] ?? 0 );
    $rating        = (int)($_POST['rating']        ?? 0);
    $comment       = trim($_POST['comment']        ?? '');

    if ($restaurant_id && $rating && $comment !== '') {
        $sql  = "INSERT INTO review
                 (restaurant_id, member_id, rating, review_text)
                 VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("iiis",
                $restaurant_id, $member_id, $rating, $comment);
            if ($stmt->execute()) {
                $message = "<p style='color:green;'>Review submitted successfully!</p>";
            } else {
                $message = "<p style='color:red;'>Error: " . htmlspecialchars($stmt->error) . "</p>";
            }
            $stmt->close();
        } else {
            $message = "<p style='color:red;'>Prepare failed: " . htmlspecialchars($conn->error) . "</p>";
        }
    } else {
        $message = "<p style='color:red;'>Please fill all fields.</p>";
    }
}

/* ─────────────── 3. Get restaurant list ─────────────── */
$restaurants = [];
$res = $conn->query("SELECT restaurant_id, name FROM restaurant ORDER BY name");
if ($res) {
    while ($row = $res->fetch_assoc()) { $restaurants[] = $row; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Leave a Review</title>
    <link rel="stylesheet" href="../assets/css/stylesheet.css">
    <style>
        /* (inline styles kept from your original) */
        body{background:#fff5e6;font-family:Arial;text-align:center;padding:40px;}
        form{background:#fff;padding:20px;display:inline-block;border-radius:10px;
             box-shadow:0 0 10px #ffcc99;}
        label{display:block;margin:15px 0 5px;font-weight:bold;}
        select,textarea{width:250px;padding:10px;border:1px solid #ddd;border-radius:5px;}
        button{background:#ff944d;color:#fff;border:none;padding:10px 20px;font-size:18px;
               border-radius:5px;cursor:pointer}
        button:hover{background:#ff7f24}
        .message{margin-top:20px}
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<h1>⭐ Leave a Review</h1>

<?php if ($message) echo "<div class='message'>$message</div>"; ?>

<form method="POST">
    <label>Select Restaurant:</label>
    <select name="restaurant_id" required>
        <option value="">-- Choose --</option>
        <?php foreach ($restaurants as $r): ?>
          <option value="<?= htmlspecialchars($r['restaurant_id']) ?>">
              <?= htmlspecialchars($r["name"]) ?>
          </option>
      <?php endforeach; ?>
    </select>

    <label>Rating (1–5):</label>
    <select name="rating" required>
        <option value="">-- Choose --</option>
        <?php for ($i=1;$i<=5;$i++): ?>
            <option value="<?= $i; ?>"><?= $i; ?></option>
        <?php endfor; ?>
    </select>

    <label>Your Review:</label>
    <textarea name="comment" rows="4" required></textarea>

    <button type="submit">Submit</button>
</form>
</body>
</html>
