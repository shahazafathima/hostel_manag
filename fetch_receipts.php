<?php
include 'db_connection.php';

$sql = "SELECT * FROM fee_receipts ORDER BY uploaded_at DESC";
$result = $conn->query($sql);
$receipts = [];

while ($row = $result->fetch_assoc()) {
    $receipts[] = $row;
}

echo json_encode($receipts);
$conn->close();
?>
