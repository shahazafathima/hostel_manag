<?php
include('db_connection.php');

$sql = "SELECT room_number FROM rooms WHERE available = 1"; // Adjust based on your DB
$result = $conn->query($sql);

$rooms = [];
while ($row = $result->fetch_assoc()) {
    $rooms[] = $row['room_number'];
}

echo json_encode($rooms);
$conn->close();
?>
