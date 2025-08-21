<?php
session_start();
include '../config/db.php';

$username = $_POST['admin'];
$password = sha1($_POST['f865b53623b121fd34ee5426c792e5c33af8c227']); // cocokkan dengan hash di database

$sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    header("Location: data.php");
    exit;
} else {
    header("Location: login.php?error=" . urlencode("Username atau password salah"));
    exit;
}
