<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    if (empty($name) || empty($email)) {
        $error = "All fields are required!";
    } else {

        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        setcookie("username", $name, time() + 3600, "/");

        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login / Input Form</title>
</head>
<body>

<h2>Login / Input Form</h2>

<?php
if ($error != "") {
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST" action="">
    Name:<br>
    <input type="text" name="name" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>"><br><br>

    Email:<br>
    <input type="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"><br><br>

    <button type="submit">Submit</button>
</form>

</body>
</html>