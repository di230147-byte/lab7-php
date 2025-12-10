<?php
session_start();
include 'db.php';

// protect this page – only logged in users
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
</head>
<body>

<h2>Users List</h2>

<p>Welcome, <?php echo $_SESSION['name']; ?> (<?php echo $_SESSION['role']; ?>)</p>
<p><a href="logout.php">Logout</a></p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th>Action</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['matric'] . "</td>";
            echo "<td>" . $row['name']   . "</td>";
            echo "<td>" . $row['role']   . "</td>";
            echo "<td>
                    <a href='update_form.php?matric=" . $row['matric'] . "'>Update</a> |
                    <a href='delete.php?matric=" . $row['matric'] . "'
                       onclick=\"return confirm('Delete this user?');\">Delete</a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No users found.</td></tr>";
    }
    ?>
</table>

</body>
</html>
