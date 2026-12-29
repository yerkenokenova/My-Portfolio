<?php
<?php include('session_check.php'); ?>

session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'member') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 100px;
        }
        h1 {
            color: #333;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            color: #0077cc;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>👋 Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    <p>This is your user dashboard.</p>
    <a href="../logout.php">Logout</a>
</body>
</html>
