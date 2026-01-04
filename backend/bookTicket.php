<?php
include "config.php";
session_start();

/* ================= AUTH CHECK ================= */
if (!isset($_SESSION['user_id'])) {
    echo "NOT_LOGGED_IN";
    exit;
}

$user_id  = $_SESSION['user_id'];
$train_id = intval($_POST['train_id']);

/* ================= VALIDATION ================= */
if ($train_id <= 0) {
    echo "INVALID_TRAIN";
    exit;
}

/* ================= CHECK SEATS ================= */
$seatQuery = "SELECT seats FROM trains WHERE id = $train_id";
$seatResult = mysqli_query($conn, $seatQuery);

if (mysqli_num_rows($seatResult) === 0) {
    echo "TRAIN_NOT_FOUND";
    exit;
}

$train = mysqli_fetch_assoc($seatResult);

if ($train['seats'] <= 0) {
    echo "NO_SEATS_AVAILABLE";
    exit;
}

/* ================= START TRANSACTION ================= */
mysqli_begin_transaction($conn);

try {
    // Insert booking
    $insertBooking = "
        INSERT INTO bookings (user_id, train_id)
        VALUES ($user_id, $train_id)
    ";
    mysqli_query($conn, $insertBooking);

    // Reduce seat count
    $updateSeats = "
        UPDATE trains
        SET seats = seats - 1
        WHERE id = $train_id
    ";
    mysqli_query($conn, $updateSeats);

    // Commit transaction
    mysqli_commit($conn);

    echo "BOOKING_SUCCESS";

} catch (Exception $e) {
    // Rollback on error
    mysqli_rollback($conn);
    echo "BOOKING_FAILED";
}
?>