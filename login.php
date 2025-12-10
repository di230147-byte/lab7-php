<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric   = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric='$matric' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name']   = $user['name'];
        $_SESSION['role']   = $user['role'];

        header("Location: users.php"); // go to Q5 page
        exit();
    } else {
        $error = "Invalid username or password, try login again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="post" action="login.php">
    <label>Matric:</label><br>
    <input type="text" name="matric" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<p><a href="register.php">Register</a> here if you have not.</p>

<?php
if ($error !== "") {
    echo "<p style='border:1px solid #000; padding:5px; margin-top:10px;'>
            $error
            <br>Try <a href='login.php'>login</a> again.
          </p>";
}
?>

</body>
</html>
