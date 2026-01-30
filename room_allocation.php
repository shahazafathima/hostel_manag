<?php
require "db_connection.php"; // Ensure this file contains a valid database connection

// Fetch all rooms
$sql = "SELECT * FROM rooms"; 
$result = mysqli_query($conn, $sql);

// Check for query errors
if (!$result) {
    die("Error fetching rooms: " . mysqli_error($conn)); // Show SQL error message
}

$rooms = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rooms[$row['room_number']] = $row;
}

// Fetch room assignments along with student details (Updated to use `students` table)
$sql_students = "SELECT ra.room_number, s.student_id, s.full_name 
                 FROM room_assignments ra
                 JOIN students s ON ra.student_id = s.student_id"; // Changed `student` to `students`

$result_students = mysqli_query($conn, $sql_students);

// Check for query errors
if (!$result_students) {
    die("Error fetching student assignments: " . mysqli_error($conn)); // Show SQL error message
}

$room_occupants = [];
while ($row = mysqli_fetch_assoc($result_students)) {
    $room_occupants[$row['room_number']][] = $row;
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Allocation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #1a1a2e, #16213e, #0f3460);
            color: white;
            text-align: center;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
        .table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        .table th {
            background: #0f3460 !important;
            color: white;
        }
        .available {
            color: #28a745;
            font-weight: bold;
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            background-color: #ff4d4d;
            border: none;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-back:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4 text-warning">Room Allocation</h2>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Room Number</th>
                <th>Capacity</th>
                <th>Current Occupants</th>
                <th>Students Assigned</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rooms as $room_number => $room): ?>
                <tr>
                    <td><?php echo htmlspecialchars($room['room_number']); ?></td>
                    <td><?php echo $room['capacity']; ?></td>
                    <td><?php echo $room['current_occupants']; ?></td>
                    <td>
                        <?php
                        if (isset($room_occupants[$room_number])) {
                            foreach ($room_occupants[$room_number] as $student) {
                                echo "ID: " . htmlspecialchars($student['student_id']) . " - " . htmlspecialchars($student['full_name']) . "<br>";
                            }
                        } else {
                            echo "<span class='available'>Available</span>";
                        }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <!-- Back Button -->
    <a href="adminbox.php" class="btn-back">Go Back</a>
</div>

</body>
</html>
