<?php
session_start();
include 'db.php';

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['matric'])) {
    header("Location: users.php");
    exit();
}

$matric = $_GET['matric'];
$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = $conn->query($sql);

if ($result->num_rows !== 1) {
    echo "User not found.";
    exit();
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>

<h2>Update User</h2>

<form method="post" action="update.php">
    <label>Matric:</label><br>
    <input type="text" name="matric" value="<?php echo $user['matric']; ?>" readonly><br><br>

    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br><br>

    <label>Access Level:</label><br>
    <select name="role">
        <option value="student"  <?php if ($user['role'] == 'student')  echo 'selected'; ?>>student</option>
        <option value="lecturer" <?php if ($user['role'] == 'lecturer') echo 'selected'; ?>>lecturer</option>
    </select><br><br>

    <button type="submit">Update</button>
    <a href="users.php">Cancel</a>
</form>

</body>
</html>
