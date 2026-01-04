<?php
session_start();
include "config.php";

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: ../frontend/login.html?error=invalid");
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    header("Location: ../frontend/login.html?error=invalid");
    exit;
}

// SESSION
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['name'] = $user['name'];

// REDIRECT (NO JSON SHOWN)
if ($user['role'] === 'admin') {
    header("Location: ../frontend/admin.html");
} else {
    header("Location: ../frontend/search.html");
}
exit;