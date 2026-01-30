<?php
session_start(); // Start the session
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #1a1a2e, #16213e, #0f3460);
            color: white;
            font-family: 'Arial', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            max-width: 600px;
            width: 90%;
        }
        .card {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.3);
            color: white;
            padding: 20px;
        }
        .card-header {
            background: #007bff;
            color: white;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            padding: 15px;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
        .card-body p {
            font-size: 18px;
            padding: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .card-footer {
            text-align: center;
            padding: 15px;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
        }
        .btn-custom {
            background: #0f3460;
            color: white;
            font-size: 16px;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.3s, transform 0.2s;
            display: inline-block;
        }
        .btn-custom:hover {
            background: #16213e;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header">Student Details</div>
        <div class="card-body">
            <?php
            if (isset($_SESSION['student'])) {
                $student = $_SESSION['student'];
                echo "<p><strong>Student ID:</strong> " . htmlspecialchars($student['student_id']) . "</p>";
                echo "<p><strong>Name:</strong> " . htmlspecialchars($student['full_name']) . "</p>";
                echo "<p><strong>Email:</strong> " . htmlspecialchars($student['email']) . "</p>";
                echo "<p><strong>Phone:</strong> " . htmlspecialchars($student['phone']) . "</p>";
                echo "<p><strong>Date of Birth:</strong> " . htmlspecialchars($student['dob']) . "</p>";
                echo "<p><strong>Department:</strong> " . htmlspecialchars($student['department']) . "</p>";
                echo "<p><strong>Guardian Name:</strong> " . htmlspecialchars($student['guardian_name']) . "</p>";
                echo "<p><strong>Guardian Phone:</strong> " . htmlspecialchars($student['guardian_phone']) . "</p>";
                echo "<p><strong>Guardian Relationship:</strong> " . htmlspecialchars($student['guardian_relationship']) . "</p>";
                echo "<p><strong>Password:</strong> " . htmlspecialchars($student['password']) . "</p>";
            } else {
                echo "<p class='text-danger text-center'>No student data found!</p>";
            }
            ?>
        </div>
        <div class="card-footer">
            <a href="studentboxes.php" class="btn btn-custom">Back to Home</a>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
