<?php
include "config.php";

$name     = trim($_POST['name']);
$email    = trim($_POST['email']);
$password = $_POST['password'];

// Basic validation
if ($name === "" || $email === "" || $password === "") {
    echo "ALL_FIELDS_REQUIRED";
    exit;
}

// Check if email already exists
$checkQuery = "SELECT id FROM users WHERE email = '$email'";
$checkResult = mysqli_query($conn, $checkQuery);

if (mysqli_num_rows($checkResult) > 0) {
    echo "EMAIL_EXISTS";
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$insertQuery = "
    INSERT INTO users (name, email, password, role)
    VALUES ('$name', '$email', '$hashedPassword', 'user')
";

if (mysqli_query($conn, $insertQuery)) {
    echo "REGISTER_SUCCESS";
} else {
    echo "REGISTER_FAILED";
}
?>