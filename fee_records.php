<?php
include 'db_connection.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fetching data
$year = date("Y");
$month = date("F");

$students = [];

// Prepare and execute student query
$sql_students = "SELECT student_id, full_name FROM students";
$stmt_students = $conn->prepare($sql_students);

if (!$stmt_students) {
    die("Error preparing students query: " . $conn->error);
}

$stmt_students->execute();
$result_students = $stmt_students->get_result();

// Process each student
while ($row = $result_students->fetch_assoc()) {
    $student_id = $row['student_id'];

    // Check payment status
    $sql_payment = "SELECT COUNT(*) as paid_count FROM fee_receipts WHERE student_id = ? AND year = ? AND month = ?";
    $stmt_payment = $conn->prepare($sql_payment);

    if (!$stmt_payment) {
        die("Error preparing fee query: " . $conn->error);
    }

    $stmt_payment->bind_param("ssi", $student_id, $year, $month);
    $stmt_payment->execute();
    $result_payment = $stmt_payment->get_result();
    $payment_data = $result_payment->fetch_assoc();

    $status = ($payment_data['paid_count'] > 0) ? "<span class='badge bg-success'>Paid</span>" : "<span class='badge bg-danger'>Not Paid</span>";

    // Store student data
    $students[] = [
        "student_id" => $student_id,
        "full_name" => $row['full_name'],
        "status" => $status
    ];
}

// Close connections
$stmt_students->close();
$stmt_payment->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Payment Status</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to right, #1a1a2e, #16213e, #0f3460);
            color: white;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 100vh;
        }
        .container {
            width: 90%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.3);
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: center;
            color: white;
        }
        th {
            background-color: rgba(255, 255, 255, 0.2);
        }
        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.1);
        }
        .btn-primary {
            background-color: #0f3460;
            border: none;
            border-radius: 8px;
        }
        .btn-primary:hover {
            background-color: #1a1a2e;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-primary">Fee Payment Status</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Payment Status (<?php echo $month . " " . $year; ?>)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student) : ?>
                    <tr>
                        <td><?php echo $student['student_id']; ?></td>
                        <td><?php echo $student['full_name']; ?></td>
                        <td><?php echo $student['status']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button onclick="goBack()" class="btn btn-primary mt-3 w-100">Go Back</button>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</body>
</html>
