<?php
include 'db_connection.php';

$year = date("Y");
$month = date("F");

// Fetch all students (Update the correct column name if needed)
$sql_students = "SELECT student_id, full_name FROM students"; // Change 'full_name' if needed
$result_students = $conn->query($sql_students);

if (!$result_students) {
    die("Query failed: " . $conn->error); // Show detailed error
}

$students = [];

while ($row = $result_students->fetch_assoc()) {
    $student_id = $row['student_id'];

    // Check if student has paid for this month
    $sql_payment = "SELECT * FROM fee_receipts WHERE student_id = ? AND year = ? AND month = ?";
    $stmt = $conn->prepare($sql_payment);
    
    if ($stmt) {
        $stmt->bind_param("iis", $student_id, $year, $month);
        $stmt->execute();
        $result_payment = $stmt->get_result();
        $status = ($result_payment->num_rows > 0) ? "Paid" : "Not Paid";
        $stmt->close(); // Close statement
    } else {
        die("Statement preparation failed: " . $conn->error);
    }

    $students[] = [
        "student_id" => $student_id,
        "name" => $row['full_name'], // Ensure this matches the correct column name
        "status" => $status
    ];
}

$conn->close();
echo json_encode($students);
?>
