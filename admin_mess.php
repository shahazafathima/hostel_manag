<?php
require "db_connection.php"; // Include database connection

// Fetch mess selection records
$sql = "SELECT id, student_id, selected_days, total_cut_days, created_at FROM mess_selection ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mess Selection Records</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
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
            max-width: 1200px;
            padding: 20px;
        }
        .table-container {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
            overflow-x: auto;
        }
        h2 {
            font-size: 24px;
            color: #00a8ff;
            margin-bottom: 20px;
            text-align: center;
        }
        .table {
            color: white;
            border-radius: 10px;
            overflow: hidden;
        }
        .table thead {
            background: rgba(0, 255, 0, 0.5);
            text-align: center;
        }
        .table tbody tr {
            transition: background 0.3s ease-in-out;
            text-align: center;
        }
        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        .btn-back {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 18px;
            font-weight: bold;
            background-color: #00a8ff;
            border: none;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
            display: inline-block;
            text-decoration: none;
        }
        .btn-back:hover {
            background-color: #007acc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mess Selection Records</h2>
        <div class="table-container">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student ID</th>
                        <th>Selected Days</th>
                        <th>Total Cut Days</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['student_id']}</td>
                                    <td>" . implode(", ", json_decode($row['selected_days'], true)) . "</td>
                                    <td>{$row['total_cut_days']}</td>
                                    <td>{$row['created_at']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>No records found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <a href="adminbox.php" class="btn-back">Back to Dashboard</a>
    </div>
</body>
</html>

<?php $conn->close(); ?>
