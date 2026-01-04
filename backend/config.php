<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "online-train-ticket";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed");
}

echo "DB Connected Successfully";
?>