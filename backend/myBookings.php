<?php
include "config.php";
session_start();

/* ================= AUTH CHECK ================= */
if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= FETCH BOOKINGS ================= */
$sql = "
    SELECT 
        t.train_no,
        t.train_name,
        t.source,
        t.destination,
        t.travel_date,
        b.booking_date
    FROM bookings b
    INNER JOIN trains t ON b.train_id = t.id
    WHERE b.user_id = $user_id
    ORDER BY b.booking_date DESC
";

$result = mysqli_query($conn, $sql);

$bookings = [];

while ($row = mysqli_fetch_assoc($result)) {
    $bookings[] = $row;
}

/* ================= RETURN JSON ================= */
echo json_encode($bookings);
?>