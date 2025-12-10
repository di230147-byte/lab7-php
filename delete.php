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

$sql = "DELETE FROM users WHERE matric='$matric'";

if ($conn->query($sql) === TRUE) {
    header("Location: users.php");
    exit();
} else {
    echo "Error deleting record: " . $conn->error;
}
