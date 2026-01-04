<?php
include "config.php";
session_start();

/* ================= AUTHORIZATION CHECK ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "UNAUTHORIZED_ACCESS";
    exit;
}

/* ================= FETCH & VALIDATE INPUT ================= */
$train_no     = trim($_POST['train_no']);
$train_name   = trim($_POST['train_name']);
$source       = trim($_POST['source']);
$destination  = trim($_POST['destination']);
$travel_date  = $_POST['travel_date'];
$seats        = intval($_POST['seats']);

if (
    $train_no === "" || $train_name === "" ||
    $source === "" || $destination === "" ||
    $travel_date === "" || $seats <= 0
) {
    echo "ALL_FIELDS_REQUIRED";
    exit;
}

/* ================= INSERT TRAIN ================= */
$sql = "
    INSERT INTO trains
    (train_no, train_name, source, destination, travel_date, seats)
    VALUES
    ('$train_no', '$train_name', '$source', '$destination', '$travel_date', $seats)
";

if (mysqli_query($conn, $sql)) {
    echo "TRAIN_ADDED_SUCCESSFULLY";
} else {
    echo "TRAIN_ADD_FAILED";
}
?>