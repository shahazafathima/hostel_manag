<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost"; 
$username = "root";  
$password = "";  
$database = "project";  

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all visitor records
$sql = "SELECT id, visitor_name, phone, relationship, student_name, class, checkin_time, checkout_time, registration_time FROM visitors";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Visitor Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to right, #1a1a2e, #16213e, #0f3460);
            color: white;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }
        .container {
            width: 90%;
            max-width: 1100px;
            background: rgba(255, 255, 255, 0.15);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
            overflow-x: auto;
        }
        h2 {
            margin-bottom: 20px;
            font-size: 24px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            border-radius: 10px;
        }
        th, td {
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
            color: white;
        }
        th {
            background: rgba(255, 255, 255, 0.3);
        }
        tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.1);
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #0f3460;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .back-btn:hover {
            background: #16213e;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Visitor Records</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Visitor Name</th>
                <th>Phone</th>
                <th>Relationship</th>
                <th>Student Name</th>
                <th>Class</th>
                <th>Check-In Time</th>
                <th>Check-Out Time</th>
                <th>Registration Time</th>
            </tr>
            
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['visitor_name']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['relationship']}</td>
                        <td>{$row['student_name']}</td>
                        <td>{$row['class']}</td>
                        <td>{$row['checkin_time']}</td>
                        <td>{$row['checkout_time']}</td>
                        <td>{$row['registration_time']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='9'>No records found</td></tr>";
            }
            ?>
        </table>

        <a href="adminbox.php" class="back-btn">Back to Dashboard</a>
    </div>

</body>
</html>

<?php
$conn->close();
?>
