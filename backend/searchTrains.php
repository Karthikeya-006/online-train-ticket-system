<?php
include "config.php";
session_start();

/*
 Optional security:
 Only logged-in users can search
*/
if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$source      = trim($_GET['source']);
$destination = trim($_GET['destination']);
$date        = $_GET['date'];

// Basic validation
if ($source === "" || $destination === "" || $date === "") {
    echo json_encode([]);
    exit;
}

// Search query
$sql = "
    SELECT id, train_no, train_name, source, destination, travel_date, seats
    FROM trains
    WHERE source = '$source'
      AND destination = '$destination'
      AND travel_date = '$date'
      AND seats > 0
";

$result = mysqli_query($conn, $sql);

$trains = [];

while ($row = mysqli_fetch_assoc($result)) {
    $trains[] = $row;
}

// Return JSON to frontend
echo json_encode($trains);
?>