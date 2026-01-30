<?php
include('db_connection.php');

$sql = "SELECT student_id FROM students WHERE registered = 0"; // Adjust this based on your DB
$result = $conn->query($sql);

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row['student_id'];
}

echo json_encode($students);
$conn->close();
?>
