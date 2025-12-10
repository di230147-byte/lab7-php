<?php
include 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric   = $_POST['matric'];
    $name     = $_POST['name'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // simple insert, according to the lab (no hashing required for this exercise)
    $sql = "INSERT INTO users (matric, name, password, role)
            VALUES ('$matric', '$name', '$password', '$role')";

    if ($conn->query($sql) === TRUE) {
        $message = "User registered successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>

<h2>Registration</h2>

<?php if ($message !== "") echo "<p><strong>$message</strong></p>"; ?>

<form method="post" action="register.php">
    <label>Matric:</label><br>
    <input type="text" name="matric" required><br><br>

    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Role:</label><br>
    <select name="role" required>
        <option value="">Please select</option>
        <option value="student">student</option>
        <option value="lecturer">lecturer</option>
    </select><br><br>

    <button type="submit">Submit</button>
</form>

<p><a href="login.php">Back to Login</a></p>

</body>
</html>
