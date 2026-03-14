<?php
session_start();

if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: /Authentication/form.php");
    exit();
}

$username = isset($_COOKIE['username']) ? $_COOKIE['username'] : $_SESSION['name'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome to Your Dashboard</h2>

<p>Hello, <strong><?php echo htmlspecialchars($username); ?></strong>!</p>
<p>Your email: <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong></p>

<form method="POST" action="logout.php">
    <button type="submit">Logout</button>
</form>

</body>
</html>