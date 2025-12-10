<?php
session_start();
include 'db.php';

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric = $_POST['matric'];
    $name   = $_POST['name'];
    $role   = $_POST['role'];

    $sql = "UPDATE users
            SET name='$name',
                role='$role'
            WHERE matric='$matric'";

    if ($conn->query($sql) === TRUE) {
        header("Location: users.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    header("Location: users.php");
    exit();
}
